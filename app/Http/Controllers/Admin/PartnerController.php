<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PartnerController extends CrudController
{
    protected function modelClass(): string
    {
        return Partner::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Mitra',
            'description' => 'Lembaga dan instansi yang bekerja sama dengan madrasah.',
            'route' => 'admin.partners',
            'permission' => 'partner',
            'upload_dir' => 'partners',
            'search' => ['name'],
            'order' => ['name', 'asc'],
            'columns' => [
                ['label' => 'Logo', 'key' => 'logo', 'type' => 'image'],
                ['label' => 'Nama', 'key' => 'name'],
                ['label' => 'Website', 'key' => 'url'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Mitra', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'url', 'label' => 'URL Website', 'type' => 'url', 'rules' => 'nullable|url|max:255'],
                ['name' => 'logo', 'label' => 'Logo', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
