<?php

namespace App\Http\Controllers\Site;

use App\Exceptions\PpdbQuotaFullException;
use App\Http\Controllers\Controller;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Support\ImageUploader;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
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

    private const MAX_NISN_CHECKS_PER_MINUTE = 30;

    public function index(Request $request): View
    {
        $period = $this->activePeriod();

        // Jalur cadangan bila JavaScript mati: form cek NISN dikirim biasa.
        $nisnCheck = $request->filled('cek_nisn')
            ? $this->nisnCheck($request->input('cek_nisn'))
            : null;

        return view('ppdb.index', [
            'period' => $period,
            'nisnCheck' => $nisnCheck,
            'remaining' => $period?->remainingQuota(),
        ]);
    }

    /**
     * Dipanggil lewat fetch dari form "Cek NISN", supaya halaman tidak
     * ikut dimuat ulang dan siswa tidak terlempar ke atas.
     */
    public function checkNisn(Request $request): JsonResponse
    {
        $key = 'ppdb-cek-nisn:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_NISN_CHECKS_PER_MINUTE)) {
            return response()->json([
                'message' => 'Terlalu banyak pengecekan NISN. Tunggu satu menit lalu coba lagi.',
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $nisnCheck = $this->nisnCheck($request->input('nisn'));

        return response()->json([
            'nisn' => $nisnCheck['nisn'],
            'valid' => $nisnCheck['valid'],
            'exists' => $nisnCheck['exists'],
            'html' => view('ppdb.partials.nisn-result', compact('nisnCheck'))->render(),
        ]);
    }

    public function status(Request $request): View
    {
        $period = $this->activePeriod();
        $result = null;
        $error = null;
        $throttleKey = 'ppdb-status:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $error = 'Terlalu banyak percobaan pengecekan status. Tunggu satu menit lalu coba lagi.';
        } elseif ($request->hasAny(['nisn', 'no_pendaftaran', 'tgl_lahir'])) {
            RateLimiter::hit($throttleKey, 60);

            $nisn = $this->digits($request->input('nisn'));
            $number = strtoupper(trim((string) $request->input('no_pendaftaran')));
            $birthDate = (string) $request->input('tgl_lahir');

            if ($nisn === '' || $number === '' || $birthDate === '') {
                $error = 'Lengkapi NISN, nomor pendaftaran, dan tanggal lahir terlebih dahulu.';
            } elseif (strlen($nisn) !== 10) {
                $error = 'NISN harus terdiri dari 10 angka.';
            } else {
                $result = PpdbRegistration::query()
                    ->where('nisn', $nisn)
                    ->where('no_pendaftaran', $number)
                    ->whereDate('tgl_lahir', $birthDate)
                    ->first();

                if (! $result) {
                    $error = 'Data pendaftaran tidak ditemukan. Periksa kembali NISN, nomor pendaftaran, dan tanggal lahir.';
                }
            }
        }

        return view('ppdb.status', compact('period', 'result', 'error'));
    }

    private function nisnCheck(mixed $raw): array
    {
        $period = $this->activePeriod();
        $nisn = $this->digits($raw);
        $valid = strlen($nisn) === 10;

        return [
            'nisn' => $nisn,
            'valid' => $valid,
            'exists' => $valid && $period !== null
                && PpdbRegistration::where('period_id', $period->id)->where('nisn', $nisn)->exists(),
            'open' => $period !== null,
        ];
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

        // Dicek sebelum berkas diunggah supaya tidak ada file yatim saat kuota penuh.
        if ($period->isFull()) {
            return back()->withInput()->withErrors(['ppdb' => $this->quotaMessage($period)]);
        }

        $berkas = [];
        foreach ($request->file('berkas', []) as $key => $file) {
            if ($file) {
                $berkas[$key] = ImageUploader::storeFile($file, 'ppdb/'.$period->id);
            }
        }

        try {
            $registration = $this->createRegistration($period, $data, $berkas);
        } catch (PpdbQuotaFullException) {
            // Kuota tersisa satu dan dua pendaftar mengirim bersamaan: yang kalah
            // harus kehilangan berkasnya juga, bukan meninggalkan file di disk.
            foreach ($berkas as $path) {
                ImageUploader::delete($path);
            }

            return back()->withInput()->withErrors(['ppdb' => $this->quotaMessage($period)]);
        } catch (QueryException $e) {
            // NISN yang sama bisa lolos pengecekan di atas bila dua tab mengirim bersamaan.
            $duplicate = PpdbRegistration::where('period_id', $period->id)
                ->where('nisn', $data['nisn'])
                ->exists();

            if (! $duplicate) {
                throw $e;
            }

            foreach ($berkas as $path) {
                ImageUploader::delete($path);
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
                    // Kunci baris gelombang supaya dua kiriman bersamaan tidak
                    // sama-sama lolos saat sisa kuota tinggal satu.
                    $locked = PpdbPeriod::query()->whereKey($period->getKey())->lockForUpdate()->firstOrFail();

                    if ($locked->quota > 0 && $locked->registrations()->count() >= $locked->quota) {
                        throw new PpdbQuotaFullException;
                    }

                    $prefix = 'PPDB'.$locked->start_date->format('Y');

                    // Nomor terakhir diambil dari penghitung gelombang, bukan dari
                    // jumlah baris, supaya nomor yang sudah terbit tidak dipakai ulang
                    // setelah pendaftar dihapus.
                    $highest = PpdbRegistration::query()
                        ->where('no_pendaftaran', 'like', $prefix.'%')
                        ->max('no_pendaftaran');

                    $sequence = max(
                        (int) $locked->last_sequence,
                        $highest ? (int) substr($highest, strlen($prefix)) : 0,
                    ) + 1;

                    do {
                        $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
                        $sequence++;
                    } while (PpdbRegistration::where('no_pendaftaran', $number)->exists());

                    $locked->forceFill(['last_sequence' => $sequence - 1])->save();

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

    private function quotaMessage(PpdbPeriod $period): string
    {
        return 'Kuota '.$period->name.' sudah penuh ('.$period->quota.' siswa). Pendaftaran tidak dapat dilanjutkan. Silakan hubungi panitia PPDB untuk informasi gelombang berikutnya.';
    }

    private function activePeriod(): ?PpdbPeriod
    {
        return PpdbPeriod::active()
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->orderByDesc('start_date')
            ->first();
    }

    private function digits(mixed $value): string
    {
        return preg_replace('/\D+/', '', (string) $value) ?? '';
    }
}
