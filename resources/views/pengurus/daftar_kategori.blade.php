@extends('layouts.pengurus')

@section('title', 'Daftar Kategori - ' . $title_kategori)
@section('page-title', 'Daftar Kategori')

@section('content')
    @include('partials.daftar-kategori-content', ['rolePrefix' => 'pengurus'])
@endsection
