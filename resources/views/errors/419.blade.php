@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Anda berakhir')
@section('message', 'Halaman ini terlalu lama dibiarkan terbuka, sehingga data keamanannya sudah kedaluwarsa. Muat ulang halaman lalu kirim ulang formulir Anda.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="btn btn-secondary">Muat Ulang Halaman</button>
@endsection
