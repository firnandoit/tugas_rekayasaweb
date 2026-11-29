@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('subtitle', 'Pesan yang dikirim melalui formulir kontak situs')

@section('content')
    <div id="crud-table">
        @include('admin.messages.table')
    </div>
@endsection
