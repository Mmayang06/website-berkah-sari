@extends('layouts.pengurus')

@section('title', 'Akun Saya - Pengurus')

@section('content')
<div class="container-fluid py-2">
    
    <div class="mb-4">
        <h4 style="font-family:'Jost', sans-serif; font-weight:600; color:var(--dark);">Akun Saya</h4>
        <p class="text-muted small">Kelola informasi profil dan keamanan akun kamu di sini.</p>
    </div>

    <ul class="nav nav-tabs border-bottom-0 mb-4" style="gap: 15px;">
        <li class="nav-item">
            <a class="nav-link active" href="#" style="border:none; border-bottom: 2px solid var(--primary); color:var(--primary); font-weight:600; padding: 8px 4px; background:transparent;">Profil Detail</a>
        </li>
    </ul>

    <div class="card-spark">
        <div class="p-0">
            
            <form action="{{ route('pengurus.akun-saya.update', auth()->user()->id) }}" method="POST" class="p-4 p-md-5">
                @csrf
                @method('PUT')
                
                <input type="hidden" name="role" value="{{ auth()->user()->role }}">
                
                @if($errors->any())
                    <div class="alert alert-danger py-2" style="border-radius:10px; font-size:0.85rem;">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="mb-5 pb-4 border-bottom">
                    <div class="mb-4">
                        <h6 style="font-family:'Jost',sans-serif; font-weight:600; color:var(--dark);">Foto Profil</h6>
                        <p class="text-muted small mb-0" style="font-size:0.8rem;">Ini akan ditampilkan di profil kamu.</p>
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-4">
                        <div style="width:80px; height:80px; border-radius:50%; background:#fef3c7; color:#b45309; font-weight:bold; font-size:2rem; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username, 0, 1)) }}
                        </div>
                        
                        <div class="w-100 p-4 text-center" style="border-radius:12px; border: 1px dashed rgba(15, 66, 41, 0.2); background:#F8FAF9; cursor:pointer;" onclick="alert('pura puranya ini file manager upload')">
                            <div style="width:40px; height:40px; border-radius:50%; background:#fff; color:var(--primary); border:1px solid rgba(15,66,41,0.08); display:flex; align-items:center; justify-content:center; margin:0 auto 10px;">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <p class="mb-1 small"><span style="color:var(--primary); font-weight:600;">Klik untuk upload</span> atau drag and drop kesini</p>
                            <p class="text-muted mb-0" style="font-size:0.75rem;">SVG, PNG, JPG (maksimal 800x400px)</p>
                        </div>
                    </div>
                </div>

                <div class="mb-5 pb-4 border-bottom">
                    <div class="mb-4">
                        <h6 style="font-family:'Jost',sans-serif; font-weight:600; color:var(--dark);">Info Personal</h6>
                        <p class="text-muted small mb-0" style="font-size:0.8rem;">Perbarui detail informasi dasar kamu.</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Username</label>
                            <input type="text" name="username" class="form-control-custom" value="{{ auth()->user()->username }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label-custom">Role Akun</label>
                            <input type="text" class="form-control-custom" value="{{ ucfirst(auth()->user()->role) }}" style="background-color:#F4F6F5;" disabled>
                        </div>
                    </div>
                </div>
                
                <div class="mb-5 pb-2">
                    <div class="mb-4">
                        <h6 style="font-family:'Jost',sans-serif; font-weight:600; color:var(--dark);">Keamanan</h6>
                        <p class="text-muted small mb-0" style="font-size:0.8rem;">Ganti password lama kamu dengan yang baru biar makin aman.</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label-custom">Password Baru</label>
                        <input type="password" name="password" class="form-control-custom" placeholder="Kosongin aja kalo ga mau ganti">
                        <small class="text-muted d-block mt-1" style="font-size:0.75rem;">Pastiin pake password yang gampang diinget.</small>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 pt-4 border-top">
                    <button type="button" class="btn-custom btn-custom-light" onclick="window.history.back()">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan</button>
                </div>
                
            </form>
            
        </div>
    </div>
    
</div>
@endsection
