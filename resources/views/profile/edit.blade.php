@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('subtitle', 'Perbarui informasi akun dan kata sandi')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="card p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
