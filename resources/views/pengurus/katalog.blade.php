@extends('layouts.pengurus')

@section('title', 'Katalog Harga - ' . ($pengepul->nama_pengepul ?? 'Mitra'))
@section('page-title', 'Katalog Harga')

@section('content')
    @include('partials.katalog-content', ['rolePrefix' => 'pengurus'])
@endsection
