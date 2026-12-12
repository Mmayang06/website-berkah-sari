@extends('layouts.ketua')

@section('title', 'Daftar Kategori - ' . $title_kategori)
@section('page-title', 'Daftar Kategori')

@section('content')
    @include('partials.daftar-kategori-content', ['rolePrefix' => 'ketua'])
@endsection
