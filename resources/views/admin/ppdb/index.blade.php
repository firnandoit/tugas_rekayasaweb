@extends('layouts.admin')

@section('title', 'Pendaftar PPDB')
@section('subtitle', 'Kelola data calon peserta didik baru')

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500">Ubah status penerimaan dan unduh data pendaftar dalam format CSV.</p>
        <a href="{{ route('admin.ppdb-registrations.export', request()->query()) }}"
           data-query-link="{{ route('admin.ppdb-registrations.export') }}" class="btn-secondary w-full sm:w-auto">
            <x-icon name="download" class="h-4 w-4" /> Ekspor CSV
        </a>
    </div>

    <div id="crud-table">
        @include('admin.ppdb.table')
    </div>
@endsection
