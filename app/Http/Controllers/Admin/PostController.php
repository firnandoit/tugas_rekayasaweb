<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends CrudController
{
    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Berita',
            'description' => 'Tulis, sunting, dan terbitkan berita madrasah.',
            'route' => 'admin.posts',
            'permission' => 'post',
            'upload_dir' => 'posts',
            'search' => ['title', 'excerpt'],
            'with' => ['category', 'author'],
            'order' => ['created_at', 'desc'],
            'view' => fn (Post $post) => route('berita.show', $post->slug),
            'columns' => [
                ['label' => 'Gambar', 'key' => 'thumbnail', 'type' => 'image'],
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'Kategori', 'key' => 'category.name'],
                ['label' => 'Status', 'key' => 'status', 'type' => 'badge',
                    'map' => ['draft' => 'Draft', 'published' => 'Terbit'],
                    'colors' => ['draft' => 'bg-gray-100 text-gray-700', 'published' => 'bg-green-100 text-green-700']],
                ['label' => 'Terbit', 'key' => 'published_at', 'type' => 'date'],
                ['label' => 'Dilihat', 'key' => 'views'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Berita', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'placeholder' => '— Pilih kategori —',
                    'options' => \App\Models\Category::orderBy('name')->pluck('name', 'id')->all()],
                ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3, 'hint' => 'Tampil pada daftar berita.'],
                ['name' => 'content', 'label' => 'Isi Berita', 'type' => 'richtext', 'required' => true, 'rules' => 'required|string'],
                ['name' => 'thumbnail', 'label' => 'Gambar Utama', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Terbit']],
                ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime', 'hint' => 'Kosongkan untuk otomatis saat status Terbit.'],
                ['name' => 'tags_text', 'label' => 'Tag', 'type' => 'text', 'hint' => 'Pisahkan dengan koma, contoh: PPDB, Prestasi'],
                ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text'],
                ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea', 'rows' => 2],
            ],
        ];
    }

    protected function rules(Request $request, ?Model $record): array
    {
        $rules = parent::rules($request, $record);
        $rules['tags_text'] = 'nullable|string';

        return $rules;
    }

    protected function query(Request $request): Builder
    {
        $query = parent::query($request);
        $user = $request->user();

        if ($user->hasRole('Guru') && ! $user->hasAnyRole(['Super Admin', 'Admin'])) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        unset($data['tags_text']);

        if (! $record) {
            $data['user_id'] = $request->user()->id;
            $data['slug'] = $this->slugify($data['title']);
        }

        if (($data['status'] ?? 'draft') === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if (($data['status'] ?? 'draft') === 'draft') {
            $data['published_at'] = null;
        }

        return $data;
    }

    protected function afterSave(Model $record, Request $request): void
    {
        $names = collect(explode(',', (string) $request->input('tags_text')))
            ->map(fn (string $name) => trim($name))
            ->filter()
            ->unique();

        $ids = $names->map(fn (string $name) => Tag::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        )->id);

        $record->tags()->sync($ids);
    }

    protected function authorizeRecord(Model $record): void
    {
        $user = auth()->user();

        if ($user->hasRole('Guru') && ! $user->hasAnyRole(['Super Admin', 'Admin'])) {
            abort_unless($record->user_id === $user->id, 403, 'Anda hanya dapat mengelola berita milik sendiri.');
        }
    }
}
