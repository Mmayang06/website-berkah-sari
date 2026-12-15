@extends('layouts.pengurus')

@section('title', 'Laporan Operasional - Silih Asih')
@section('page-title', 'Laporan Operasional')

@section('content')
    @include('partials.laporan-operasional-content', ['rolePrefix' => 'pengurus'])
@endsection
