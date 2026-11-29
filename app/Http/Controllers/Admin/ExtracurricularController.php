<?php

namespace App\Http\Controllers\Admin;

use App\Models\Extracurricular;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ExtracurricularController extends CrudController
{
    protected function modelClass(): string
    {
        return Extracurricular::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Ekstrakurikuler',
            'description' => 'Kegiatan pengembangan bakat dan minat siswa.',
            'route' => 'admin.extracurriculars',
            'permission' => 'extracurricular',
            'upload_dir' => 'extracurriculars',
            'search' => ['name', 'mentor'],
            'order' => ['name', 'asc'],
            'columns' => [
                ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
                ['label' => 'Nama', 'key' => 'name'],
                ['label' => 'Pembina', 'key' => 'mentor'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Ekstrakurikuler', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'mentor', 'label' => 'Pembina', 'type' => 'text'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
                ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
