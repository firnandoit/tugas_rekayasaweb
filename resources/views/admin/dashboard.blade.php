@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kondisi situs dan madrasah')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Berita', 'value' => $stats['posts'], 'icon' => 'news', 'color' => 'bg-brand-50 text-brand-700', 'route' => 'admin.posts.index', 'permission' => 'post.view'],
            ['label' => 'Pendaftar PPDB Baru', 'value' => $stats['ppdb_new'], 'icon' => 'clipboard', 'color' => 'bg-amber-50 text-amber-700', 'route' => 'admin.ppdb-registrations.index', 'permission' => 'ppdb.view'],
            ['label' => 'Pesan Belum Dibaca', 'value' => $stats['messages'], 'icon' => 'mail', 'color' => 'bg-sky-50 text-sky-700', 'route' => 'admin.messages.index', 'permission' => 'message.view'],
            ['label' => 'Guru & Staf Aktif', 'value' => $stats['teachers'], 'icon' => 'users', 'color' => 'bg-purple-50 text-purple-700', 'route' => 'admin.teachers.index', 'permission' => 'teacher.view'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            @if (auth()->user()->can($card['permission']))
                <a href="{{ route($card['route']) }}" class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $card['color'] }}">
                        <x-icon :name="$card['icon']" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($card['value'], 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                    </div>
                </a>
            @endif
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card p-5 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Pendaftar PPDB per Bulan</h2>
                <span class="badge bg-brand-50 text-brand-700">6 bulan terakhir</span>
            </div>

            <div class="flex h-48 items-end gap-3">
                @foreach ($monthly as $month)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <span class="text-xs font-semibold text-gray-600">{{ $month['total'] }}</span>
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-md bg-brand-500 transition-all" style="height: {{ max(4, ($month['total'] / $max) * 100) }}%"></div>
                        </div>
                        <span class="text-xs text-gray-400">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-5">
            <h2 class="mb-3 font-bold text-gray-900">Aktivitas Terakhir</h2>
            <ul class="space-y-3">
                @forelse ($activities as $activity)
                    <li class="flex gap-3 text-sm">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-brand-500"></span>
                        <div>
                            <p class="text-gray-700">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-400">
                                {{ $activity->causer?->name ?? 'Sistem' }} &middot; {{ $activity->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-gray-400">Belum ada aktivitas tercatat.</li>
                @endforelse
            </ul>
        </div>
    </div>

    @can('post.view')
        <div class="card mt-6 overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-bold text-gray-900">Berita Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-brand-700 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPosts as $post)
                            <tr>
                                <td class="font-medium text-gray-800">{{ $post->title }}</td>
                                <td>{{ $post->category?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
                                    </span>
                                </td>
                                <td>{{ $post->published_at ? tanggal_id($post->published_at) : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endcan
@endsection
