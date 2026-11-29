<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Support\ImageUploader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends CrudController
{
    protected function modelClass(): string
    {
        return Gallery::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Galeri',
            'description' => 'Album foto dan video kegiatan madrasah.',
            'route' => 'admin.galleries',
            'permission' => 'gallery',
            'upload_dir' => 'galleries',
            'search' => ['title'],
            'with_count' => ['items'],
            'order' => ['created_at', 'desc'],
            'view' => fn (Gallery $gallery) => route('galeri.show', $gallery->slug),
            'extra_action' => [
                'label' => 'Kelola Foto',
                'icon' => 'image',
                'url' => fn (Gallery $gallery) => route('admin.galleries.items', $gallery->id),
            ],
            'columns' => [
                ['label' => 'Cover', 'key' => 'cover', 'type' => 'image'],
                ['label' => 'Judul Album', 'key' => 'title'],
                ['label' => 'Jumlah Item', 'key' => 'items_count'],
            ],
            'fields' => [
                ['name' => 'title', 'label' => 'Judul Album', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'hint' => 'Kosongkan untuk dibuat otomatis.'],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3],
                ['name' => 'cover', 'label' => 'Gambar Cover', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        $data['slug'] = filled($data['slug'] ?? null)
            ? Str::slug($data['slug'])
            : ($record?->slug ?? $this->slugify($data['title'], $record));

        return $data;
    }

    public function items(int $id): View
    {
        $gallery = Gallery::with('items')->findOrFail($id);

        return view('admin.galleries.items', compact('gallery'));
    }

    public function storeItems(Request $request, int $id): JsonResponse
    {
        $gallery = Gallery::findOrFail($id);

        $data = $request->validate([
            'type' => 'required|in:foto,video',
            'files.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'url' => 'nullable|url|max:255',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($data['type'] === 'foto') {
            $files = $request->file('files', []);

            if (count($files) === 0) {
                return response()->json(['message' => 'Pilih minimal satu foto.', 'errors' => ['files' => ['Pilih minimal satu foto.']]], 422);
            }

            foreach ($files as $file) {
                GalleryItem::create([
                    'gallery_id' => $gallery->id,
                    'type' => 'foto',
                    'file' => ImageUploader::store($file, 'galleries/'.$gallery->id),
                    'caption' => $data['caption'] ?? null,
                ]);
            }
        } else {
            if (empty($data['url'])) {
                return response()->json(['message' => 'URL video wajib diisi.', 'errors' => ['url' => ['URL video wajib diisi.']]], 422);
            }

            GalleryItem::create([
                'gallery_id' => $gallery->id,
                'type' => 'video',
                'url' => $data['url'],
                'caption' => $data['caption'] ?? null,
            ]);
        }

        if (! $gallery->cover) {
            $gallery->update(['cover' => $gallery->items()->where('type', 'foto')->value('file')]);
        }

        return response()->json(['message' => 'Item galeri berhasil ditambahkan.']);
    }

    public function destroyItem(int $itemId): JsonResponse
    {
        $item = GalleryItem::findOrFail($itemId);
        ImageUploader::delete($item->file);
        $item->delete();

        return response()->json(['message' => 'Item galeri berhasil dihapus.']);
    }
}
