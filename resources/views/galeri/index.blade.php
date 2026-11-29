@extends('layouts.public')

@section('meta_title', 'Galeri — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Album dokumentasi kegiatan ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Galeri Kegiatan" subtitle="Dokumentasi kegiatan belajar dan aktivitas madrasah." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $gallery)
                <a href="{{ route('galeri.show', $gallery->slug) }}" class="group relative overflow-hidden rounded-2xl shadow-sm ring-1 ring-gray-100">
                    <img src="{{ $gallery->cover ? \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->cover) : asset('images/placeholder.svg') }}"
                         alt="{{ $gallery->title }}" class="h-60 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <h2 class="font-bold text-white">{{ $gallery->title }}</h2>
                        <p class="text-xs text-gray-200">{{ $gallery->items_count }} item &middot; {{ $gallery->description ? \Illuminate\Support\Str::limit($gallery->description, 50) : '' }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Belum ada album galeri.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $galleries->links() }}</div>
    </section>
@endsection
