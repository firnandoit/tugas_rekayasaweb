<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends CrudController
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Kategori',
            'description' => 'Kelompokkan berita berdasarkan kategori.',
            'route' => 'admin.categories',
            'permission' => 'category',
            'upload_dir' => 'categories',
            'search' => ['name'],
            'with_count' => ['posts'],
            'order' => ['name', 'asc'],
            'columns' => [
                ['label' => 'Nama', 'key' => 'name'],
                ['label' => 'Slug', 'key' => 'slug'],
                ['label' => 'Jumlah Berita', 'key' => 'posts_count'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100'],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk dibuat otomatis dari nama.'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : ($record?->slug ?? $this->slugify($data['name'], $record));

        return $data;
    }
}
