@extends('layouts.ketua')

@section('title', 'Laporan Operasional - Silih Asih')
@section('page-title', 'Laporan Operasional')

@section('content')
    @include('partials.laporan-operasional-content', ['rolePrefix' => 'ketua'])
@endsection
