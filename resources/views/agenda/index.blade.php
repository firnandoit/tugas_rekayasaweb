@extends('layouts.public')

@section('meta_title', 'Agenda — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Jadwal kegiatan dan agenda madrasah ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Agenda Kegiatan" subtitle="Jadwal kegiatan madrasah yang akan datang." />

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse ($events as $event)
                @php $past = $event->start_at->isPast(); @endphp
                <a href="{{ route('agenda.show', $event) }}"
                   class="flex gap-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-100 transition hover:ring-brand-200 {{ $past ? 'opacity-70' : '' }}">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-lg {{ $past ? 'bg-gray-400' : 'bg-brand-700' }} text-white">
                        <span class="text-xl font-extrabold leading-none">{{ $event->start_at->format('d') }}</span>
                        <span class="text-[10px] uppercase">{{ $event->start_at->translatedFormat('M Y') }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-gray-900">{{ $event->title }}</h2>
                            @if ($past)
                                <span class="badge bg-gray-100 text-gray-500">Selesai</span>
                            @else
                                <span class="badge bg-green-100 text-green-700">Akan datang</span>
                            @endif
                        </div>
                        <p class="mt-1 flex flex-wrap items-center gap-3 text-xs text-gray-400">
                            <span class="inline-flex items-center gap-1"><x-brand-icon name="clock" class="h-3.5 w-3.5" /> {{ $event->start_at->format('H:i') }} WIB</span>
                            @if ($event->location)
                                <span class="inline-flex items-center gap-1"><x-brand-icon name="map" class="h-3.5 w-3.5" /> {{ $event->location }}</span>
                            @endif
                        </p>
                        <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ strip_tags($event->description) }}</p>
                    </div>
                </a>
            @empty
                <p class="rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Belum ada agenda kegiatan.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $events->links() }}</div>
    </section>
@endsection
