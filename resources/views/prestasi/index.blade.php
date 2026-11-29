@extends('layouts.public')

@section('meta_title', 'Prestasi — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Capaian dan prestasi siswa ' . setting('site_name', config('app.name')) . ' di berbagai tingkat kompetisi.')

@section('content')
    <x-page-header title="Prestasi Siswa" subtitle="Capaian membanggakan peserta didik di berbagai kompetisi." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($achievements as $achievement)
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
                    <img src="{{ $achievement->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($achievement->image) : asset('images/placeholder.svg') }}"
                         alt="{{ $achievement->title }}" class="h-44 w-full object-cover">
                    <div class="p-5">
                        <div class="flex items-center gap-2">
                            <span class="badge bg-accent-100 text-accent-700">{{ $achievement->level }}</span>
                            <span class="text-xs text-gray-400">{{ $achievement->year }}</span>
                        </div>
                        <h2 class="mt-3 font-bold leading-snug text-gray-900">{{ $achievement->title }}</h2>
                        @if ($achievement->student_name)
                            <p class="mt-1 text-sm text-gray-500">{{ $achievement->student_name }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Data prestasi belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
