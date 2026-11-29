<?php

namespace App\Http\Controllers\Admin;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TeacherController extends CrudController
{
    protected function modelClass(): string
    {
        return Teacher::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Guru & Staf',
            'description' => 'Data tenaga pendidik dan kependidikan.',
            'route' => 'admin.teachers',
            'permission' => 'teacher',
            'upload_dir' => 'teachers',
            'search' => ['name', 'nip', 'subject'],
            'order' => ['order', 'asc'],
            'columns' => [
                ['label' => 'Foto', 'key' => 'photo', 'type' => 'image'],
                ['label' => 'Nama', 'key' => 'name'],
                ['label' => 'Jabatan', 'key' => 'position'],
                ['label' => 'Mata Pelajaran', 'key' => 'subject'],
                ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'nip', 'label' => 'NIP', 'type' => 'text'],
                ['name' => 'position', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100'],
                ['name' => 'subject', 'label' => 'Mata Pelajaran', 'type' => 'text'],
                ['name' => 'photo', 'label' => 'Foto', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
                ['name' => 'order', 'label' => 'Urutan', 'type' => 'number'],
                ['name' => 'is_active', 'label' => 'Tampilkan di situs', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
