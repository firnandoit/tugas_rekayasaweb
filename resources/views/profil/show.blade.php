@extends('layouts.public')

@section('meta_title', $page->title . ' — ' . setting('site_name', config('app.name')))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($page->content), 150))

@section('content')
    <x-page-header :title="$page->title" subtitle="{{ setting('tagline') }}" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside class="space-y-2">
                <p class="mb-2 text-xs font-bold uppercase tracking-widest text-gray-400">Halaman Profil</p>
                @foreach ($pages as $item)
                    <a href="{{ route('profil.show', $item->slug) }}"
                       class="block rounded-lg px-4 py-2.5 text-sm font-semibold transition {{ $item->id === $page->id ? 'bg-brand-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-100 hover:bg-brand-50 hover:text-brand-700' }}">
                        {{ $item->title }}
                    </a>
                @endforeach

                <div class="mt-6 rounded-xl bg-brand-50 p-4 text-sm text-brand-800 ring-1 ring-brand-100">
                    <p class="font-bold">Butuh informasi?</p>
                    <p class="mt-1 text-xs leading-relaxed">Hubungi kami melalui halaman kontak atau WhatsApp resmi madrasah.</p>
                    <a href="{{ route('kontak.index') }}" class="mt-3 inline-flex text-xs font-bold text-brand-700 underline">Buka halaman kontak</a>
                </div>
            </aside>

            <article class="card p-6 sm:p-8">
                @if ($page->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($page->image) }}"
                         alt="{{ $page->title }}" class="mb-6 h-64 w-full rounded-xl object-cover">
                @endif

                <div class="prose-content max-w-none">
                    {!! sanitize_html($page->content) !!}
                </div>

                <div class="mt-8 border-t border-gray-100 pt-6 text-sm text-gray-500">
                    <p>Terakhir diperbarui {{ tanggal_id($page->updated_at) }}.</p>
                </div>
            </article>
        </div>
    </section>
@endsection
