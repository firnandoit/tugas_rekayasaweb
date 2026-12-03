@extends('layouts.public')

@section('meta_title', $event->title . ' — ' . setting('site_name', config('app.name')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($event->description), 150))

@section('content')
    <x-page-header title="Detail Agenda" :subtitle="$event->location" />

    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('agenda.index') }}" class="mb-6 inline-block text-sm font-semibold text-brand-700 hover:underline">&larr; Semua agenda</a>

        <article class="card p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                <span class="badge bg-brand-50 text-brand-700">{{ $event->start_at->translatedFormat('l, j F Y') }}</span>
                <span>{{ $event->start_at->format('H:i') }} WIB</span>
            </div>

            <h1 class="mt-3 text-2xl font-extrabold leading-tight text-gray-900">{{ $event->title }}</h1>

            <dl class="mt-5 grid gap-3 rounded-xl bg-gray-50 p-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Mulai</dt>
                    <dd class="font-semibold text-gray-800">{{ tanggal_id($event->start_at, true) }} WIB</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Selesai</dt>
                    <dd class="font-semibold text-gray-800">{{ $event->end_at ? tanggal_id($event->end_at, true) . ' WIB' : '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Lokasi</dt>
                    <dd class="font-semibold text-gray-800">{{ $event->location ?: '-' }}</dd>
                </div>
            </dl>

            <div class="prose-content mt-6 max-w-none">
                {!! sanitize_html($event->description) !!}
            </div>
        </article>
    </section>
@endsection
