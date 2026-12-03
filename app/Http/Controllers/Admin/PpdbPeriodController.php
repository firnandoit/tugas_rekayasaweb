<?php

namespace App\Http\Controllers\Admin;

use App\Models\PpdbPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PpdbPeriodController extends CrudController
{
    protected function modelClass(): string
    {
        return PpdbPeriod::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Periode PPDB',
            'description' => 'Atur gelombang dan kuota penerimaan peserta didik baru.',
            'route' => 'admin.ppdb-periods',
            'permission' => 'ppdb',
            'upload_dir' => 'ppdb',
            'search' => ['name'],
            'order' => ['start_date', 'desc'],
            'columns' => [
                ['label' => 'Nama Periode', 'key' => 'name'],
                ['label' => 'Mulai', 'key' => 'start_date', 'type' => 'date'],
                ['label' => 'Berakhir', 'key' => 'end_date', 'type' => 'date'],
                ['label' => 'Kuota', 'key' => 'quota'],
                ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Periode', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255', 'placeholder' => 'PPDB 2026/2027'],
                ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true, 'rules' => 'required|date'],
                ['name' => 'end_date', 'label' => 'Tanggal Berakhir', 'type' => 'date', 'required' => true, 'rules' => 'required|date|after_or_equal:start_date'],
                ['name' => 'quota', 'label' => 'Kuota', 'type' => 'number', 'required' => true, 'rules' => 'required|integer|min:0', 'hint' => 'Isi 0 bila tidak dibatasi.'],
                ['name' => 'is_active', 'label' => 'Aktifkan periode ini', 'type' => 'checkbox', 'hint' => 'Hanya satu gelombang yang boleh aktif. Mengaktifkan periode ini akan menonaktifkan gelombang lain.'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_active']) {
            // Kalau dua gelombang aktif bersamaan, activePeriod() bisa memilih
            // gelombang yang salah dan NISN yang sama bisa dipakai mendaftar dua kali.
            PpdbPeriod::query()
                ->where('is_active', true)
                ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                ->update(['is_active' => false]);
        }

        return $data;
    }

    protected function beforeDelete(Model $record): void
    {
        $count = $record->registrations()->count();

        // Tanpa penjagaan ini, cascadeOnDelete() menghapus seluruh pendaftar
        // gelombang tersebut dalam satu klik.
        if ($count > 0) {
            abort(422, 'Gelombang ini masih memiliki '.$count.' pendaftar. Hapus atau pindahkan pendaftarnya terlebih dahulu.');
        }
    }
}
