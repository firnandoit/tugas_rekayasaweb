@extends('layouts.public')

@section('meta_title', 'Berita & Informasi — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Kumpulan berita, kegiatan, dan informasi terbaru dari ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Berita & Informasi" subtitle="Ikuti kabar terbaru seputar kegiatan dan prestasi madrasah." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_300px]">
            <div>
                <form method="GET" action="{{ route('berita.index') }}" class="mb-6 flex flex-wrap items-center gap-2">
                    <div class="relative flex-1">
                        <x-brand-icon name="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-gray-400" />
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita…"
                               class="input w-full pl-9">
                    </div>
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    @if (request('tag'))
                        <input type="hidden" name="tag" value="{{ request('tag') }}">
                    @endif
                    <button type="submit" class="btn-primary">Cari</button>
                    @if (request()->hasAny(['q', 'kategori', 'tag']))
                        <a href="{{ route('berita.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Reset</a>
                    @endif
                </form>

                @if (request('kategori') || request('tag') || request('q'))
                    <p class="mb-4 text-sm text-gray-500">
                        Menampilkan {{ $posts->total() }} hasil
                        @if (request('kategori')) untuk kategori <strong>{{ request('kategori') }}</strong>@endif
                        @if (request('tag')) dengan tag <strong>#{{ request('tag') }}</strong>@endif
                        @if (request('q')) untuk pencarian "<strong>{{ request('q') }}</strong>"@endif
                    </p>
                @endif

                <div class="grid gap-6 sm:grid-cols-2">
                    @forelse ($posts as $post)
                        <article class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                            <a href="{{ route('berita.show', $post->slug) }}" class="block overflow-hidden">
                                <img src="{{ $post->thumbnail ? \Illuminate\Support\Facades\Storage::disk('public')->url($post->thumbnail) : asset('images/placeholder.svg') }}"
                                     alt="{{ $post->title }}" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                            </a>
                            <div class="p-5">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                                    <span class="badge bg-brand-50 text-brand-700">{{ $post->category?->name ?? 'Umum' }}</span>
                                    <span>{{ tanggal_id($post->published_at) }}</span>
                                    <span>&middot; {{ $post->views }}x dibaca</span>
                                </div>
                                <h2 class="mt-3 line-clamp-2 font-bold leading-snug text-gray-900">
                                    <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-brand-700">{{ $post->title }}</a>
                                </h2>
                                <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ $post->excerpt }}</p>
                                <a href="{{ route('berita.show', $post->slug) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                                    Baca selengkapnya <x-brand-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-2 rounded-xl bg-gray-50 p-10 text-center">
                            <p class="text-sm text-gray-500">Tidak ada berita yang cocok dengan filter Anda.</p>
                            <a href="{{ route('berita.index') }}" class="mt-3 inline-block text-sm font-semibold text-brand-700 underline">Lihat semua berita</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">{{ $posts->links() }}</div>
            </div>

            <aside class="space-y-6">
                <div class="card p-5">
                    <h3 class="mb-3 font-bold text-gray-900">Kategori</h3>
                    <ul class="space-y-1.5 text-sm">
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('berita.index', ['kategori' => $category->slug]) }}"
                                   class="flex items-center justify-between rounded-lg px-3 py-1.5 transition {{ request('kategori') === $category->slug ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-xs text-gray-400">{{ $category->posts_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card p-5">
                    <h3 class="mb-3 font-bold text-gray-900">Paling Dibaca</h3>
                    <ol class="space-y-3 text-sm">
                        @foreach ($popular as $item)
                            <li class="flex gap-3">
                                <span class="font-extrabold text-brand-300">{{ $loop->iteration }}</span>
                                <a href="{{ route('berita.show', $item->slug) }}" class="leading-snug text-gray-600 hover:text-brand-700">{{ $item->title }}</a>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="card p-5">
                    <h3 class="mb-3 font-bold text-gray-900">Tag Populer</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <a href="{{ route('berita.index', ['tag' => $tag->slug]) }}"
                               class="badge bg-gray-100 text-gray-600 transition hover:bg-brand-100 hover:text-brand-700">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
