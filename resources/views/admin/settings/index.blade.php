@php
    use Illuminate\Support\Facades\Storage;

    $labels = [
        'umum' => 'Umum',
        'tampilan' => 'Tampilan',
        'beranda' => 'Beranda',
        'profil' => 'Profil',
        'kontak' => 'Kontak',
        'sosmed' => 'Media Sosial',
    ];
@endphp

@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('subtitle', 'Semua teks dan gambar situs dapat diubah dari sini')

@section('content')
    <div x-data="{ tab: '{{ $groups->keys()->first() }}' }">
        <div class="mb-4 flex flex-wrap gap-2">
            @foreach ($groups as $group => $items)
                <button type="button" @click="tab = '{{ $group }}'"
                    :class="tab === '{{ $group }}' ? 'bg-brand-700 text-white shadow-sm' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50'"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-1">
                    {{ $labels[$group] ?? ucfirst($group) }}
                </button>
            @endforeach
        </div>

        @foreach ($groups as $group => $items)
            <form x-show="tab === '{{ $group }}'" x-cloak
                  data-crud-form data-reload-on-success
                  action="{{ route('admin.settings.update', $group) }}"
                  method="POST" enctype="multipart/form-data"
                  class="card">
                @csrf

                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-bold text-gray-900">{{ $labels[$group] ?? ucfirst($group) }}</h2>
                    <p class="text-sm text-gray-500">Perubahan langsung tampil di situs publik setelah disimpan.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                    @foreach ($items as $setting)
                        @php $full = in_array($setting->type, ['textarea', 'image'], true) ? 'sm:col-span-2' : ''; @endphp

                        <div class="{{ $full }}">
                            <label for="setting-{{ $setting->key }}" class="label">{{ $setting->label }}</label>

                            @if ($setting->type === 'image')
                                <div data-image-field class="flex items-center gap-4 rounded-lg border border-dashed border-gray-300 p-3">
                                    <img data-image-preview
                                         src="{{ $setting->value ? Storage::disk('public')->url($setting->value) : asset('images/placeholder.svg') }}"
                                         alt="Pratinjau" class="h-20 w-28 rounded-lg object-cover ring-1 ring-gray-200">
                                    <div class="flex-1">
                                        <input type="file" id="setting-{{ $setting->key }}" name="{{ $setting->key }}"
                                               accept="image/jpeg,image/png,image/webp" class="input" data-image-input>
                                        <p class="mt-1 text-xs text-gray-400">JPG, PNG, WEBP. Maks 2 MB.</p>
                                        @if ($setting->value)
                                            <label class="mt-2 inline-flex items-center gap-2 text-xs font-medium text-red-600">
                                                <input type="checkbox" name="remove_{{ $setting->key }}" value="1"
                                                       class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                Hapus gambar
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            @elseif ($setting->type === 'textarea')
                                <textarea id="setting-{{ $setting->key }}" name="{{ $setting->key }}" rows="3" class="input">{{ $setting->value }}</textarea>
                            @elseif ($setting->type === 'color')
                                <div class="flex items-center gap-2">
                                    <input type="color" id="setting-{{ $setting->key }}" name="{{ $setting->key }}"
                                           value="{{ $setting->value ?: '#047857' }}" class="h-10 w-14 cursor-pointer rounded border border-gray-300">
                                    <span class="text-xs text-gray-400">{{ $setting->value }}</span>
                                </div>
                            @else
                                <input type="{{ $setting->type === 'url' ? 'url' : 'text' }}"
                                       id="setting-{{ $setting->key }}" name="{{ $setting->key }}"
                                       value="{{ $setting->value }}" class="input">
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end border-t border-gray-100 px-4 py-4 sm:px-6">
                    <button type="submit" class="btn-primary w-full sm:w-auto">Simpan {{ $labels[$group] ?? ucfirst($group) }}</button>
                </div>
            </form>
        @endforeach
    </div>
@endsection
