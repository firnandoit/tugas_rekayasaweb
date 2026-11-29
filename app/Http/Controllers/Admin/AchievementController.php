<?php

namespace App\Http\Controllers\Admin;

use App\Models\Achievement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AchievementController extends CrudController
{
    protected function modelClass(): string
    {
        return Achievement::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Prestasi',
            'description' => 'Capaian siswa pada berbagai kompetisi.',
            'route' => 'admin.achievements',
            'permission' => 'achievement',
            'upload_dir' => 'achievements',
            'search' => ['title', 'student_name'],
            'order' => ['year', 'desc'],
            'columns' => [
                ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
                ['label' => 'Prestasi', 'key' => 'title'],
                ['label' => 'Tingkat', 'key' => 'level'],
                ['label' => 'Tahun', 'key' => 'year'],
                ['label' => 'Siswa', 'key' => 'student_name'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Nama Prestasi', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'level', 'label' => 'Tingkat', 'type' => 'select', 'required' => true, 'rules' => 'required|string|max:50',
                    'options' => ['Sekolah' => 'Sekolah', 'Kabupaten' => 'Kabupaten', 'Provinsi' => 'Provinsi', 'Nasional' => 'Nasional', 'Internasional' => 'Internasional']],
                ['name' => 'year', 'label' => 'Tahun', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:4'],
                ['name' => 'student_name', 'label' => 'Nama Siswa / Tim', 'type' => 'text'],
                ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
