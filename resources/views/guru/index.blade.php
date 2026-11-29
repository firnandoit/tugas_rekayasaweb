@extends('layouts.public')

@section('meta_title', 'Guru & Staf — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Tenaga pendidik dan kependidikan ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Guru & Tenaga Kependidikan" subtitle="Tenaga pendidik profesional yang mendampingi setiap peserta didik." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
            @forelse ($teachers as $teacher)
                <div class="group overflow-hidden rounded-2xl bg-white text-center shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                    <img src="{{ $teacher->photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo) : asset('images/placeholder.svg') }}"
                         alt="{{ $teacher->name }}" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-gray-900">{{ $teacher->name }}</h3>
                        <p class="mt-1 text-xs font-semibold text-brand-600">{{ $teacher->position }}</p>
                        @if ($teacher->subject)
                            <p class="text-xs text-gray-400">{{ $teacher->subject }}</p>
                        @endif
                        @if ($teacher->nip)
                            <p class="mt-1 text-[11px] text-gray-300">NIP {{ $teacher->nip }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Data guru belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
