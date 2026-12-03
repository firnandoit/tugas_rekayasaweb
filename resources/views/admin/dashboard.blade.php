@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kondisi situs dan madrasah')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Berita', 'value' => $stats['posts'], 'icon' => 'news', 'route' => 'admin.posts.index', 'permission' => 'post.view', 'tone' => 'brand'],
            ['label' => 'Pendaftar PPDB Baru', 'value' => $stats['ppdb_new'], 'icon' => 'clipboard', 'route' => 'admin.ppdb-registrations.index', 'permission' => 'ppdb.view', 'tone' => 'brand'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $stats['messages'], 'icon' => 'mail', 'route' => 'admin.messages.index', 'permission' => 'message.view', 'tone' => $stats['messages'] > 0 ? 'amber' : 'brand'],
            ['label' => 'Guru & Staf Aktif', 'value' => $stats['teachers'], 'icon' => 'users', 'route' => 'admin.teachers.index', 'permission' => 'teacher.view', 'tone' => 'brand'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            @if (auth()->user()->can($card['permission']))
                <a href="{{ route($card['route']) }}"
                   class="card group flex items-start justify-between gap-4 p-5 transition hover:border-brand-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 tabular-nums">{{ number_format($card['value'], 0, ',', '.') }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition group-hover:scale-105 {{ $card['tone'] === 'amber' ? 'bg-amber-50 text-amber-700' : 'bg-brand-50 text-brand-700' }}">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                </a>
            @endif
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card flex flex-col p-5 lg:col-span-2">
            <div class="mb-5 flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-gray-900">Pendaftar PPDB per Bulan</h2>
                    <p class="text-xs text-gray-500">Enam bulan terakhir</p>
                </div>
                <span class="badge bg-brand-50 text-brand-700">{{ number_format($monthly->sum('total'), 0, ',', '.') }} pendaftar</span>
            </div>

            <div class="flex min-h-[12rem] flex-1 gap-2 sm:gap-3" role="img" aria-label="Grafik jumlah pendaftar PPDB per bulan">
                @foreach ($monthly as $month)
                    <div class="flex h-full flex-1 flex-col items-center gap-2">
                        <span class="text-xs font-semibold tabular-nums text-gray-600">{{ $month['total'] }}</span>
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-md bg-brand-500 transition-colors hover:bg-brand-600"
                                 style="height: {{ $month['total'] > 0 ? max(6, ($month['total'] / $max) * 100) : 0 }}%"
                                 title="{{ $month['label'] }}: {{ $month['total'] }} pendaftar"></div>
                        </div>
                        <span class="text-xs text-gray-500">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-5">
            <h2 class="mb-4 font-bold text-gray-900">Aktivitas Terakhir</h2>
            <ul class="space-y-3">
                @forelse ($activities as $activity)
                    <li class="flex gap-3 text-sm">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                            <x-icon name="history" class="h-3.5 w-3.5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-gray-700">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $activity->causer?->name ?? 'Sistem' }} &middot; {{ $activity->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-gray-500">Belum ada aktivitas tercatat.</li>
                @endforelse
            </ul>
        </div>
    </div>

    @can('post.view')
        <div class="card mt-6 overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                <h2 class="font-bold text-gray-900">Berita Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-brand-700 hover:underline">Lihat semua</a>
            </div>
            <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel berita terbaru">
                <table class="table-admin">
                    <thead>
                        <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPosts as $post)
                            <tr>
                                <td data-label="Judul" class="font-medium text-gray-800">{{ $post->title }}</td>
                                <td data-label="Kategori">{{ $post->category?->name ?? '-' }}</td>
                                <td data-label="Status">
                                    <span class="badge {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                                    </span>
                                </td>
                                <td data-label="Tanggal">{{ $post->published_at ? tanggal_id($post->published_at) : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td data-label="" colspan="4" class="py-8 text-center text-gray-400">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan
@endsection
