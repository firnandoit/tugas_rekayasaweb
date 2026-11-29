@extends('layouts.public')

@section('meta_title', 'Pengumuman — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Pengumuman resmi ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Pengumuman" subtitle="Informasi resmi terbaru dari madrasah." />

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <a href="{{ route('pengumuman.show', $announcement) }}"
                   class="block rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:ring-brand-200">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                        <span class="badge bg-brand-50 text-brand-700">Pengumuman</span>
                        <span>{{ tanggal_id($announcement->created_at) }}</span>
                        @if ($announcement->end_date)
                            <span>&middot; berlaku s.d. {{ tanggal_id($announcement->end_date) }}</span>
                        @endif
                    </div>
                    <h2 class="mt-2 font-bold text-gray-900">{{ $announcement->title }}</h2>
                    <p class="mt-1 line-clamp-2 text-sm text-gray-500">{{ strip_tags($announcement->content) }}</p>
                    <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">
                        Baca selengkapnya <x-brand-icon name="arrow-right" class="h-4 w-4" />
                    </span>
                </a>
            @empty
                <p class="rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Belum ada pengumuman.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $announcements->links() }}</div>
    </section>
@endsection
