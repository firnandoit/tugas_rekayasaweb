@extends('layouts.public')

@section('meta_title', $gallery->title . ' — Galeri ' . setting('site_name', config('app.name')))
@section('meta_description', $gallery->description ?: 'Dokumentasi ' . $gallery->title)

@section('content')
    <x-page-header :title="$gallery->title" :subtitle="$gallery->description" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ lightbox: null }">
        <div class="mb-6">
            <a href="{{ route('galeri.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">&larr; Semua album</a>
        </div>

        @php
            $photos = $gallery->items->where('type', 'foto');
            $videos = $gallery->items->where('type', 'video');
        @endphp

        @if ($photos->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($photos as $item)
                    @php $src = $item->file ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->file) : asset('images/placeholder.svg'); @endphp
                    <button type="button" @click="lightbox = '{{ $src }}'"
                            class="group relative aspect-square overflow-hidden rounded-xl ring-1 ring-gray-100">
                        <img src="{{ $src }}" alt="{{ $item->caption }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-0 flex items-end bg-gradient-to-t from-black/60 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
                            <span class="text-xs font-medium text-white">{{ $item->caption ?: 'Perbesar' }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        @endif

        @if ($videos->isNotEmpty())
            <div class="mt-10">
                <h2 class="mb-4 text-xl font-extrabold text-gray-900">Video</h2>
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($videos as $item)
                        @php
                            $videoId = null;
                            if ($item->url && preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([\w-]{11})/', $item->url, $m)) {
                                $videoId = $m[1];
                            }
                        @endphp
                        <div class="overflow-hidden rounded-xl bg-black shadow-sm ring-1 ring-gray-100">
                            @if ($videoId)
                                <iframe class="aspect-video w-full" src="https://www.youtube.com/embed/{{ $videoId }}" title="{{ $item->caption }}" allowfullscreen loading="lazy"></iframe>
                            @else
                                <div class="flex aspect-video items-center justify-center text-sm text-gray-300">
                                    <a href="{{ $item->url }}" target="_blank" rel="noopener" class="underline">Buka video</a>
                                </div>
                            @endif
                            @if ($item->caption)
                                <p class="bg-white px-4 py-2 text-sm text-gray-600">{{ $item->caption }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($gallery->items->isEmpty())
            <p class="rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Belum ada item pada album ini.</p>
        @endif

        <div x-show="lightbox" x-cloak x-transition.opacity
             class="fixed inset-0 z-[60] flex items-center justify-center bg-black/90 p-4"
             @click="lightbox = null" @keydown.escape.window="lightbox = null">
            <button type="button" class="absolute right-5 top-5 text-white/80 hover:text-white" @click="lightbox = null" aria-label="Tutup">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <img :src="lightbox" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain shadow-2xl" @click.stop>
        </div>
    </section>
@endsection
