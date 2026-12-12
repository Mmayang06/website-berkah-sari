@extends('layouts.ketua')

@section('title', 'Penyetoran ke Induk - Silih Asih')
@section('page-title', 'Penyetoran ke Induk')

@section('content')
    @include('partials.penyetoran-content', ['rolePrefix' => 'ketua'])
@endsection
