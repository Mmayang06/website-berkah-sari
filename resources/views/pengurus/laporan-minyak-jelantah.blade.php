@extends('layouts.pengurus')

@section('title', 'Laporan Minyak Jelantah - Silih Asih')
@section('page-title', 'Laporan Minyak Jelantah')

@section('content')
    @include('partials.laporan-minyak-jelantah-content', ['rolePrefix' => 'pengurus'])
@endsection
