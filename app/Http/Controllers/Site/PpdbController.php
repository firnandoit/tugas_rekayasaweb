<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PpdbController extends Controller
{
    public function index(): View
    {
        $period = PpdbPeriod::active()
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        $result = null;
        $error = null;

        if (request()->filled('no_pendaftaran') || request()->filled('nisn')) {
            $registration = PpdbRegistration::where('no_pendaftaran', request('no_pendaftaran'))
                ->where('nisn', request('nisn'))
                ->first();

            $registration ? $result = $registration : $error = 'Data pendaftaran tidak ditemukan. Periksa kembali nomor pendaftaran dan NISN.';
        }

        return view('ppdb.index', compact('period', 'result', 'error'));
    }

    public function store(Request $request): RedirectResponse
    {
        $period = PpdbPeriod::active()
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        abort_unless($period, 403, 'Pendaftaran PPDB sedang ditutup.');

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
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
        ]);

        $berkas = [];
        foreach ($request->file('berkas', []) as $key => $file) {
            if ($file) {
                $berkas[$key] = ImageUploader::storeFile($file, 'ppdb/'.$period->id);
            }
        }

        $registration = DB::transaction(function () use ($data, $berkas, $period) {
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

        return redirect()->route('ppdb.success', $registration->no_pendaftaran);
    }

    public function success(string $no): View
    {
        $registration = PpdbRegistration::where('no_pendaftaran', $no)->firstOrFail();

        return view('ppdb.success', compact('registration'));
    }
}
