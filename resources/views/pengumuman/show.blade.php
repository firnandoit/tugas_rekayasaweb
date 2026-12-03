@extends('layouts.public')

@section('meta_title', $announcement->title . ' — ' . setting('site_name', config('app.name')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($announcement->content), 150))

@section('content')
    <x-page-header title="Pengumuman" subtitle="Informasi resmi madrasah" />

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('pengumuman.index') }}" class="mb-6 inline-block text-sm font-semibold text-brand-700 hover:underline">&larr; Semua pengumuman</a>

        <article class="card p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                <span class="badge bg-brand-50 text-brand-700">Pengumuman</span>
                <span>{{ tanggal_id($announcement->created_at) }}</span>
            </div>

            <h1 class="mt-3 text-2xl font-extrabold leading-tight text-gray-900">{{ $announcement->title }}</h1>

            @if ($announcement->start_date || $announcement->end_date)
                <p class="mt-3 rounded-lg bg-gray-50 px-4 py-2 text-sm text-gray-600">
                    Masa berlaku:
                    <strong>{{ $announcement->start_date ? tanggal_id($announcement->start_date) : '-' }}</strong>
                    s.d.
                    <strong>{{ $announcement->end_date ? tanggal_id($announcement->end_date) : '-' }}</strong>
                </p>
            @endif

            <div class="prose-content mt-6 max-w-none">
                {!! sanitize_html($announcement->content) !!}
            </div>

            @if ($announcement->file)
                <div class="mt-8 border-t border-gray-100 pt-6">
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($announcement->file) }}" target="_blank"
                       class="btn-primary">
                        <x-icon name="download" class="h-4 w-4" /> Unduh Lampiran
                    </a>
                </div>
            @endif
        </article>
    </section>
@endsection
