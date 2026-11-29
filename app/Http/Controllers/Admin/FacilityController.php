<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class FacilityController extends CrudController
{
    protected function modelClass(): string
    {
        return Facility::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Fasilitas',
            'description' => 'Sarana dan prasarana pendukung pembelajaran.',
            'route' => 'admin.facilities',
            'permission' => 'facility',
            'upload_dir' => 'facilities',
            'search' => ['name', 'description'],
            'order' => ['name', 'asc'],
            'columns' => [
                ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
                ['label' => 'Nama Fasilitas', 'key' => 'name'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
                ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
