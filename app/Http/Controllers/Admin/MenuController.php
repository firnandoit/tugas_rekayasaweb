<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends CrudController
{
    protected function modelClass(): string
    {
        return Menu::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Menu Navigasi',
            'description' => 'Atur menu yang tampil pada navbar situs publik.',
            'route' => 'admin.menus',
            'permission' => 'menu',
            'upload_dir' => 'menus',
            'search' => ['title', 'url'],
            'with' => ['parent'],
            'order' => ['order', 'asc'],
            'columns' => [
                ['label' => 'Judul', 'key' => 'title'],
                ['label' => 'URL', 'key' => 'url'],
                ['label' => 'Induk', 'key' => 'parent.title'],
                ['label' => 'Urutan', 'key' => 'order'],
                ['label' => 'Status', 'key' => 'is_active', 'type' => 'bool'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Menu', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:100'],
                ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255', 'placeholder' => '/berita'],
                ['name' => 'parent_id', 'label' => 'Menu Induk', 'type' => 'select', 'placeholder' => '— Tidak ada induk —',
                    'options' => Menu::whereNull('parent_id')->orderBy('order')->pluck('title', 'id')->all()],
                ['name' => 'order', 'label' => 'Urutan', 'type' => 'number'],
                ['name' => 'is_active', 'label' => 'Tampilkan menu ini', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function rules(Request $request, ?Model $record): array
    {
        $rules = parent::rules($request, $record);
        $rules['parent_id'] = ['nullable', 'exists:menus,id'];

        if ($record) {
            $rules['parent_id'][] = Rule::notIn([$record->id]);
        }

        return $rules;
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['is_active'] = $request->boolean('is_active');
        $data['parent_id'] = $data['parent_id'] ?: null;

        return $data;
    }
}
