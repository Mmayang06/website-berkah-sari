@extends('layouts.ketua')

@section('title', 'Tabungan Nasabah - Silih Asih')
@section('page-title', 'Tabungan Nasabah')

@section('content')

<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Tabungan Nasabah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Penyaluran hasil bersih bank sampah &amp; minyak jelantah tiap nasabah.
    </p>
</div>

@include('partials.tabungan-nasabah-content')

@endsection

