@extends('layouts.admin')

@section('title', $config['title'])
@section('subtitle', $config['description'] ?? 'Kelola data ' . strtolower($config['title']))

@section('content')
    @if (auth()->user()->can($config['permission'].'.create'))
        <div class="mb-4 flex justify-end">
            <button type="button" class="btn-primary w-full sm:w-auto" data-modal-url="{{ route($config['route'].'.create') }}">
                <x-icon name="plus" class="h-4 w-4" /> Tambah {{ $config['title'] }}
            </button>
        </div>
    @endif

    <div id="crud-table">
        @include('admin.crud.table')
    </div>
@endsection
