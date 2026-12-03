@extends('errors.layout')

@section('code', '500')
@section('title', 'Terjadi kesalahan pada server')
@section('message', 'Permintaan Anda gagal diproses. Coba beberapa saat lagi. Jika masalah berlanjut, sampaikan waktu kejadiannya kepada pengelola situs.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-secondary">Coba Lagi</button>
@endsection
