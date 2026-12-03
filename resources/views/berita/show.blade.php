@extends('layouts.public')

@section('meta_title', ($post->meta_title ?: $post->title) . ' — ' . setting('site_name', config('app.name')))
@section('meta_description', $post->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150))
@section('og_type', 'article')
@section('og_image', $post->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) : setting_image('hero_image'))

@section('content')
    <x-page-header :title="$post->category?->name ?? 'Berita'" subtitle="Berita & informasi madrasah" />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            <article class="card overflow-hidden">
                <img src="{{ $post->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) : asset('images/placeholder.svg') }}"
                     alt="{{ $post->title }}" class="h-72 w-full object-cover sm:h-96">

                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                        <span class="badge bg-brand-50 text-brand-700">{{ $post->category?->name ?? 'Umum' }}</span>
                        <span>{{ tanggal_id($post->published_at, true) }}</span>
                        <span>&middot; {{ $post->author?->name ?? 'Redaksi' }}</span>
                        <span>&middot; {{ $post->views }}x dibaca</span>
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold leading-tight text-gray-900 sm:text-3xl">{{ $post->title }}</h1>

                    @if ($post->excerpt)
                        <p class="mt-3 border-l-4 border-brand-300 pl-4 text-base italic text-gray-500">{{ $post->excerpt }}</p>
                    @endif

                    <div class="prose-content mt-6 max-w-none">
                        {!! sanitize_html($post->content) !!}
                    </div>

                    @if ($post->tags->isNotEmpty())
                        <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-6">
                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-400">Tag:</span>
                            @foreach ($post->tags as $tag)
                                <a href="{{ route('berita.index', ['tag' => $tag->slug]) }}"
                                   class="badge bg-gray-100 text-gray-600 hover:bg-brand-100 hover:text-brand-700">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-6">
                        <span class="text-sm font-semibold text-gray-500">Bagikan:</span>
                        @php $shareUrl = urlencode(request()->fullUrl()); $shareTitle = urlencode($post->title); @endphp
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                           class="btn btn-sm bg-[#1877f2] text-white hover:opacity-90">Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener"
                           class="btn btn-sm bg-gray-900 text-white hover:opacity-90">X / Twitter</a>
                        <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                           class="btn btn-sm bg-green-500 text-white hover:opacity-90">WhatsApp</a>
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ request()->fullUrl() }}').then(() => alert('Tautan berita disalin.'))"
                                class="btn-secondary btn-sm">Salin Tautan</button>
                    </div>
                </div>
            </article>

            <aside class="space-y-6">
                <div class="card p-5">
                    <h3 class="mb-3 font-bold text-gray-900">Berita Terkait</h3>
                    <div class="space-y-4">
                        @forelse ($related as $item)
                            <a href="{{ route('berita.show', $item->slug) }}" class="group flex gap-3">
                                <img src="{{ $item->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->thumbnail) : asset('images/placeholder.svg') }}"
                                     alt="" class="h-16 w-20 shrink-0 rounded-lg object-cover">
                                <div>
                                    <h4 class="line-clamp-2 text-sm font-semibold leading-snug text-gray-700 group-hover:text-brand-700">{{ $item->title }}</h4>
                                    <p class="mt-1 text-xs text-gray-400">{{ tanggal_id($item->published_at) }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-gray-400">Belum ada berita terkait.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-xl bg-brand-700 p-5 text-white">
                    <h3 class="font-bold">Ikuti Kami</h3>
                    <p class="mt-1 text-sm text-brand-100">Dapatkan informasi terbaru melalui media sosial resmi madrasah.</p>
                    <a href="{{ route('berita.index') }}" class="mt-4 inline-flex text-sm font-semibold text-accent-300 hover:text-accent-200">
                        Semua berita &rarr;
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
