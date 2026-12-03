<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Support\ImageUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PpdbRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $this->filtered($request)->paginate(15)->appends($request->except(['partial', 'page']));
        $periods = PpdbPeriod::orderBy('name')->get();

        if ($request->boolean('partial')) {
            return view('admin.ppdb.table', compact('registrations', 'periods'));
        }

        return view('admin.ppdb.index', compact('registrations', 'periods'));
    }

    public function show(PpdbRegistration $registration): View
    {
        return view('admin.ppdb.show', ['registration' => $registration->load('period')]);
    }

    public function update(Request $request, PpdbRegistration $registration): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:baru,diterima,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $registration->update($data);

        return response()->json(['message' => 'Status pendaftar berhasil diperbarui.']);
    }

    public function destroy(PpdbRegistration $registration): JsonResponse
    {
        // Berkas pendaftar disimpan di disk publik dan tidak ikut terhapus
        // bersama baris database.
        foreach (($registration->berkas ?? []) as $path) {
            ImageUploader::delete($path);
        }

        $registration->delete();

        return response()->json(['message' => 'Data pendaftar berhasil dihapus.']);
    }

    public function export(Request $request): StreamedResponse
    {
        $registrations = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No Pendaftaran', 'Nama', 'NISN', 'Tempat Lahir', 'Tanggal Lahir', 'JK', 'Asal Sekolah', 'Nama Orang Tua', 'No HP', 'Alamat', 'Periode', 'Status', 'Catatan', 'Tanggal Daftar']);

            foreach ($registrations as $registration) {
                fputcsv($handle, [
                    $registration->no_pendaftaran,
                    $registration->nama,
                    $registration->nisn,
                    $registration->tempat_lahir,
                    $registration->tgl_lahir?->format('Y-m-d'),
                    $registration->jk,
                    $registration->asal_sekolah,
                    $registration->nama_ortu,
                    $registration->no_hp,
                    $registration->alamat,
                    $registration->period?->name,
                    $registration->status,
                    $registration->catatan,
                    $registration->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'pendaftar-ppdb-'.now()->format('Ymd-His').'.csv');
    }

    private function filtered(Request $request)
    {
        return PpdbRegistration::query()
            ->with('period')
            ->when($request->input('q'), function ($query, $term) {
                $query->where(fn ($inner) => $inner->where('nama', 'like', "%{$term}%")
                    ->orWhere('nisn', 'like', "%{$term}%")
                    ->orWhere('no_pendaftaran', 'like', "%{$term}%"));
            })
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->input('period_id'), fn ($query, $period) => $query->where('period_id', $period))
            ->latest();
    }
}
