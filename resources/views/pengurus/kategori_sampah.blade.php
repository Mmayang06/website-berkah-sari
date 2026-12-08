@extends('layouts.pengurus')

@section('title', 'Kategori Sampah - Silih Asih')
@section('page-title', 'Kategori Sampah')


@section('content')

    <div class="container-fluid py-2">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="mb-1 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Kategori Sampah</h4>
                <p class="text-muted mb-0 small">Daftar kategori sampah yang dikelola</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                    <div class="d-inline-flex align-items-center justify-content-center mb-4"
                        style="width: 72px; height: 72px; border-radius: 18px; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08);">
                        <i class="fas fa-recycle fa-2x text-primary"></i>
                    </div>
                    <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Bank Sampah</h4>
                    <p class="mb-4 text-muted small" style="max-width: 360px;">Pengelolaan kategori sampah anorganik seperti plastik, kertas, kardus, botol kaca, dan logam.</p>
                    <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.daftar-kategori', 'sampah') }}">Lihat</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                    <div class="d-inline-flex align-items-center justify-content-center mb-4"
                        style="width: 72px; height: 72px; border-radius: 18px; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08);">
                        <i class="fas fa-oil-can fa-2x text-primary"></i>
                    </div>
                    <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Minyak Jelantah</h4>
                    <p class="mb-4 text-muted small" style="max-width: 360px;">Pengelolaan limbah minyak jelantah bekas pakai rumah tangga untuk didaur ulang.</p>
                    <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.daftar-kategori', 'minyak-jelantah') }}">Lihat</a>
                </div>
            </div>
        </div>
    </div>
@endsection
