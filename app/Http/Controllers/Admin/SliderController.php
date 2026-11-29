<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SliderController extends CrudController
{
    protected function modelClass(): string
    {
        return Slider::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Slider',
            'description' => 'Banner utama yang tampil di bagian atas beranda.',
            'route' => 'admin.sliders',
            'permission' => 'slider',
            'upload_dir' => 'sliders',
            'search' => ['title'],
            'order' => ['order', 'asc'],
            'columns' => [
                ['label' => 'Gambar', 'key' => 'image', 'type' => 'image'],
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Urutan', 'key' => 'order'],
                ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'subtitle', 'label' => 'Subjudul', 'type' => 'text'],
                ['name' => 'image', 'label' => 'Gambar Slider', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
                ['name' => 'link', 'label' => 'Tautan', 'type' => 'text', 'placeholder' => '/ppdb'],
                ['name' => 'order', 'label' => 'Urutan', 'type' => 'number'],
                ['name' => 'is_active', 'label' => 'Tampilkan slider ini', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
