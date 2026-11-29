<?php

namespace App\Http\Controllers\Admin;

use App\Models\Program;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProgramController extends CrudController
{
    protected function modelClass(): string
    {
        return Program::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Program',
            'description' => 'Program akademik dan unggulan madrasah.',
            'route' => 'admin.programs',
            'permission' => 'program',
            'upload_dir' => 'programs',
            'search' => ['name', 'description'],
            'order' => ['name', 'asc'],
            'columns' => [
                ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
                ['label' => 'Nama Program', 'key' => 'name'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Program', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
                ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
