@extends('layouts.public')

@section('meta_title', 'Program — ' . setting('site_name', config('app.name')))
@section('meta_description', 'Program akademik dan unggulan ' . setting('site_name', config('app.name')) . '.')

@section('content')
    <x-page-header title="Program Madrasah" subtitle="Pilihan program akademik dan unggulan untuk masa depan peserta didik." />

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <div class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100 transition hover:-translate-y-1 hover:shadow-lg">
                    <img src="{{ $program->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($program->image) : asset('images/placeholder.svg') }}"
                         alt="{{ $program->name }}" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-5">
                        <h2 class="font-bold text-gray-900">{{ $program->name }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $program->description }}</p>
                    </div>
                </div>
            @empty
                <p class="col-span-full rounded-xl bg-gray-50 p-10 text-center text-sm text-gray-400">Data program belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
