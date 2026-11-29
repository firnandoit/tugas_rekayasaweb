@extends('layouts.admin')

@section('title', $config['title'])
@section('subtitle', $config['description'] ?? 'Kelola data ' . strtolower($config['title']))

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-500">{{ $config['description'] ?? '' }}</p>

        @if (auth()->user()->can($config['permission'].'.create'))
            <button type="button" class="btn-primary" data-modal-url="{{ route($config['route'].'.create') }}">
                <x-icon name="plus" class="h-4 w-4" /> Tambah {{ $config['title'] }}
            </button>
        @endif
    </div>

    <div id="crud-table">
        @include('admin.crud.table')
    </div>
@endsection
