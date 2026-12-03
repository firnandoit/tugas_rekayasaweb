@extends('errors.layout')

@section('code', '401')
@section('title', 'Perlu masuk terlebih dahulu')
@section('message', 'Halaman ini hanya bisa dibuka setelah Anda masuk ke akun madrasah.')

@section('actions')
    <a href="{{ url('/login') }}" class="btn btn-secondary">Masuk</a>
@endsection
