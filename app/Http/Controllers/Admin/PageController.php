<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends CrudController
{
    protected function modelClass(): string
    {
        return Page::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Halaman',
            'description' => 'Halaman statis seperti sejarah, visi misi, dan struktur organisasi.',
            'route' => 'admin.pages',
            'permission' => 'page',
            'upload_dir' => 'pages',
            'search' => ['title', 'slug'],
            'order' => ['title', 'asc'],
            'view' => fn (Page $page) => route('profil.show', $page->slug),
            'columns' => [
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Slug', 'key' => 'slug'],
                ['label' => 'Status', 'key' => 'is_published', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Halaman', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk dibuat otomatis.'],
                ['name' => 'content', 'label' => 'Isi Halaman', 'type' => 'richtext'],
                ['name' => 'image', 'label' => 'Gambar Halaman', 'type' => 'image'],
                ['name' => 'is_published', 'label' => 'Terbitkan halaman ini', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : ($record?->slug ?? $this->slugify($data['title'], $record));

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
