@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola akun, status aktif, dan role pengguna')

@section('content')
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-gray-500">Akun hanya dapat dibuat oleh administrator. Registrasi publik dinonaktifkan.</p>
        <button type="button" class="btn-primary w-full sm:w-auto" data-modal-url="{{ route('admin.users.create') }}">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Pengguna
        </button>
    </div>

    <div id="crud-table">
        @include('admin.users.table')
    </div>
@endsection
