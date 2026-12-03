@extends('errors.layout')

@section('code', '404')
@section('title', 'Halaman tidak ditemukan')
@section('message', 'Alamat yang Anda buka mungkin salah, sudah dipindahkan, atau memang tidak pernah ada. Coba mulai lagi dari beranda.')

@section('actions')
<a href="{{ url('/berita') }}" class="btn btn-secondary">Lihat Berita</a>
@endsection