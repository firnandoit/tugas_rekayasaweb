@extends('layouts.public')

@section('meta_title', 'Unduhan — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Unduh dokumen, formulir, dan berkas penting ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Pusat Unduhan" subtitle="Dokumen, formulir, dan berkas penting madrasah." />

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        @php
            $grouped = $downloads->getCollection()->groupBy(fn ($item) => $item->category ?: 'Umum');
        @endphp

        @forelse ($grouped as $category => $items)
            <div class="mb-8">
                <h2 class="mb-3 text-sm font-bold uppercase tracking-widest text-gray-400">{{ $category }}</h2>
                <div class="space-y-3">
                    @foreach ($items as $download)
                        <div class="flex flex-wrap items-center gap-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                <x-icon name="download" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-semibold text-gray-800">{{ $download->title }}</h3>
                                <p class="text-xs text-gray-400">
                                    {{ strtoupper(pathinfo($download->file, PATHINFO_EXTENSION)) }}
                                    &middot; {{ $download->download_count }}x diunduh
                                    &middot; {{ tanggal_id($download->created_at) }}
                                </p>
                            </div>
                            <a href="{{ route('unduhan.download', $download) }}" class="btn-primary btn-sm">Unduh</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Belum ada berkas yang tersedia.</p>
        @endforelse

        <div class="mt-8">{{ $downloads->links() }}</div>
    </section>
@endsection
