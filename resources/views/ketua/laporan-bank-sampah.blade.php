@extends('layouts.ketua')

@section('title', 'Laporan Dana Nasabah - Silih Asih')
@section('page-title', 'Laporan Dana Nasabah')

@section('content')
    @include('partials.laporan-bank-sampah-content', ['rolePrefix' => 'ketua'])
@endsection
