@extends('layouts.admin')

@section('title', 'Role & Permission')
@section('subtitle', 'Atur hak akses setiap role')

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500">Super Admin selalu memiliki seluruh akses melalui Gate::before.</p>
        <button type="button" class="btn-primary w-full sm:w-auto" data-modal-url="{{ route('admin.roles.create') }}">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Role
        </button>
    </div>

    <div id="crud-table">
        @include('admin.roles.table')
    </div>
@endsection
