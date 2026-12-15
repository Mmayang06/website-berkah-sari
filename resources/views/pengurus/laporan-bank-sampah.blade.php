@extends('layouts.pengurus')

@section('title', 'Laporan Bank Sampah - Silih Asih')
@section('page-title', 'Laporan Bank Sampah')

@section('content')
    @include('partials.laporan-bank-sampah-content', ['rolePrefix' => 'pengurus'])
@endsection
