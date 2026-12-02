<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Support\ImageUploader;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PpdbController extends Controller
{
    /**
     * Kiriman ulang dengan NISN dan nomor HP yang sama dalam rentang ini
     * dianggap double submit (klik ganda / refresh), bukan pendaftaran baru.
     */
    private const DUPLICATE_WINDOW_MINUTES = 10;

    private const MAX_ATTEMPTS_PER_MINUTE = 20;

    public function index(Request $request): View
    {
        $period = $this->activePeriod();

        $result = null;
        $error = null;
        $nisnCheck = null;

        if ($request->filled('cek_nisn')) {
            $nisn = $this->digits($request->input('cek_nisn'));

            $nisnCheck = [
                'nisn' => $nisn,
                'exists' => $period && $nisn !== ''
                    && PpdbRegistration::where('period_id', $period->id)->where('nisn', $nisn)->exists(),
            ];
        }

        if ($request->filled('nisn') && $request->filled('tgl_lahir')) {
            $registration = PpdbRegistration::query()
                ->where('nisn', $this->digits($request->input('nisn')))
                ->whereDate('tgl_lahir', $request->input('tgl_lahir'))
                ->latest('id')
                ->first();

            $registration
                ? $result = $registration
                : $error = 'Data pendaftaran tidak ditemukan. Periksa kembali NISN dan tanggal lahir.';
        } elseif ($request->filled('no_pendaftaran') || $request->filled('nisn')) {
            $registration = PpdbRegistration::where('no_pendaftaran', $request->input('no_pendaftaran'))
                ->where('nisn', $request->input('nisn'))
                ->first();

            $registration
                ? $result = $registration
                : $error = 'Data pendaftaran tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.';
        }

        return view('ppdb.index', compact('period', 'result', 'error', 'nisnCheck'));
    }

    public function store(Request $request): RedirectResponse
    {
        $period = $this->activePeriod();

        abort_unless($period, 403, 'Pendaftaran PPDB sedang ditutup.');

        $throttleKey = 'ppdb-store:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS_PER_MINUTE)) {
            return back()->withInput()->withErrors([
                'ppdb' => 'Terlalu banyak percobaan pengiriman. Tunggu satu menit lalu coba lagi.',
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        // Kolom jebakan: manusia tidak melihatnya, bot biasanya mengisinya.
        if ($request->filled('website')) {
            return redirect()->route('ppdb.index');
        }

        $request->merge(['nisn' => $this->digits($request->input('nisn'))]);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|digits:10',
            'tempat_lahir' => 'required|string|max:100',
            'tgl_lahir' => 'required|date|before:today',
            'jk' => 'required|in:L,P',
            'asal_sekolah' => 'required|string|max:255',
            'nama_ortu' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'alamat' => 'required|string|max:1000',
            'berkas.ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'berkas.kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'berkas.akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'berkas.foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.digits' => 'NISN harus terdiri dari 10 angka.',
        ]);

        $existing = PpdbRegistration::where('period_id', $period->id)
            ->where('nisn', $data['nisn'])
            ->first();

        if ($existing) {
            $samePhone = $this->digits($existing->no_hp) === $this->digits($data['no_hp']);
            $recent = $existing->created_at?->gt(now()->subMinutes(self::DUPLICATE_WINDOW_MINUTES)) ?? false;

            if ($samePhone && $recent) {
                return redirect()->route('ppdb.success', $existing->no_pendaftaran);
            }

            return back()->withInput()->withErrors(['nisn' => $this->duplicateMessage($data['nisn'])]);
        }

        $berkas = [];
        foreach ($request->file('berkas', []) as $key => $file) {
            if ($file) {
                $berkas[$key] = ImageUploader::storeFile($file, 'ppdb/'.$period->id);
            }
        }

        try {
            $registration = $this->createRegistration($period, $data, $berkas);
        } catch (QueryException $e) {
            // NISN yang sama bisa lolos pengecekan di atas bila dua tab mengirim bersamaan.
            $duplicate = PpdbRegistration::where('period_id', $period->id)
                ->where('nisn', $data['nisn'])
                ->exists();

            if (! $duplicate) {
                throw $e;
            }

            return back()->withInput()->withErrors(['nisn' => $this->duplicateMessage($data['nisn'])]);
        }

        RateLimiter::clear($throttleKey);

        return redirect()->route('ppdb.success', $registration->no_pendaftaran);
    }

    public function success(string $no): View
    {
        $registration = PpdbRegistration::where('no_pendaftaran', $no)->firstOrFail();

        return view('ppdb.success', compact('registration'));
    }

    private function createRegistration(PpdbPeriod $period, array $data, array $berkas): PpdbRegistration
    {
        $attempt = 0;

        while (true) {
            try {
                return DB::transaction(function () use ($period, $data, $berkas) {
                    $sequence = $period->registrations()->count() + 1;

                    do {
                        $number = 'PPDB'.$period->start_date->format('Y').str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
                        $sequence++;
                    } while (PpdbRegistration::where('no_pendaftaran', $number)->exists());

                    return PpdbRegistration::create([
                        'period_id' => $period->id,
                        'no_pendaftaran' => $number,
                        'nama' => $data['nama'],
                        'nisn' => $data['nisn'],
                        'tempat_lahir' => $data['tempat_lahir'],
                        'tgl_lahir' => $data['tgl_lahir'],
                        'jk' => $data['jk'],
                        'asal_sekolah' => $data['asal_sekolah'],
                        'nama_ortu' => $data['nama_ortu'],
                        'no_hp' => $data['no_hp'],
                        'alamat' => $data['alamat'],
                        'berkas' => $berkas,
                        'status' => 'baru',
                    ]);
                });
            } catch (QueryException $e) {
                // Nomor pendaftaran bisa bentrok saat dua kiriman masuk bersamaan; coba nomor berikutnya.
                if (++$attempt >= 3) {
                    throw $e;
                }
            }
        }
    }

    private function duplicateMessage(string $nisn): string
    {
        return 'NISN '.$nisn.' sudah terdaftar pada gelombang ini. Jika ini pendaftaran Anda, cek status dengan NISN dan tanggal lahir. Jika NISN yang Anda masukkan keliru, perbaiki lalu kirim ulang.';
    }

    private function activePeriod(): ?PpdbPeriod
    {
        return PpdbPeriod::active()
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();
    }

    private function digits(mixed $value): string
    {
        return preg_replace('/\D+/', '', (string) $value) ?? '';
    }
}
