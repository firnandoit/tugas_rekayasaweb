@php use Illuminate\Support\Facades\Storage; @endphp

<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-2xl px-4">
        <div class="card">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Kelola Galeri</h2>
                    <p class="text-sm text-gray-500">{{ $gallery->title }}</p>
                </div>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="max-h-72 overflow-y-auto p-4">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @forelse ($gallery->items as $item)
                        <div class="group relative overflow-hidden rounded-lg border border-gray-200">
                            @if ($item->type === 'foto')
                                <img src="{{ $item->file ? Storage::disk('public')->url($item->file) : asset('images/placeholder.svg') }}" class="h-28 w-full object-cover" alt="">
                            @else
                                <div class="flex h-28 w-full items-center justify-center bg-gray-100 text-xs text-gray-500">Video</div>
                            @endif
                            <p class="truncate px-2 py-1 text-xs text-gray-500">{{ $item->caption ?: ($item->type === 'foto' ? 'Foto' : $item->url) }}</p>
                            <button type="button"
                                class="absolute right-1 top-1 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-red-600 opacity-100 shadow transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100"
                                data-item-delete-url="{{ route('admin.galleries.items.destroy', $item->id) }}"
                                data-refresh-url="{{ route('admin.galleries.items', $gallery->id) }}"
                                title="Hapus item" aria-label="Hapus item galeri">
                                <x-icon name="trash" class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    @empty
                        <p class="col-span-3 py-6 text-center text-sm text-gray-400">Belum ada item pada album ini.</p>
                    @endforelse
                </div>
            </div>

            <form data-items-form action="{{ route('admin.galleries.items.store', $gallery->id) }}"
                  data-refresh-url="{{ route('admin.galleries.items', $gallery->id) }}"
                  enctype="multipart/form-data"
                  class="space-y-3 border-t border-gray-100 p-6">
                @csrf

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="label">Jenis</label>
                        <select name="type" class="input" onchange="this.form.querySelector('[data-photo-fields]').classList.toggle('hidden', this.value !== 'foto'); this.form.querySelector('[data-video-fields]').classList.toggle('hidden', this.value !== 'video')">
                            <option value="foto">Foto</option>
                            <option value="video">Video</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Keterangan</label>
                        <input type="text" name="caption" class="input" placeholder="Keterangan (opsional)">
                    </div>
                </div>

                <div data-photo-fields>
                    <label class="label">Pilih Foto (bisa banyak)</label>
                    <input type="file" name="files[]" accept="image/jpeg,image/png,image/webp" multiple class="input">
                </div>

                <div data-video-fields class="hidden">
                    <label class="label">URL Video (YouTube)</label>
                    <input type="url" name="url" class="input" placeholder="https://youtube.com/watch?v=...">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary w-full sm:w-auto">Tambah Item</button>
                </div>
            </form>
        </div>
    </div>
</div>
