@extends('layouts.ketua')

@section('title', 'Kelola User - Admin Silih Asih')
@section('page-title', 'Kelola User')

@section('content')

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size:0.85rem;">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" style="font-size:0.85rem;">
    <ul class="mb-0">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="table-card-custom mb-4">
    <div class="table-header-control">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 340px;">
            <form method="GET" action="{{ route('ketua.kelola-user') }}" id="formFilter" class="d-flex gap-2 w-100">
                <div class="position-relative w-100">
                    <i class="fas fa-search position-absolute top-50 translate-middle-y text-muted" style="left: 14px; font-size: 0.85rem; pointer-events: none;"></i>
                    <input type="text" name="cari" id="cariUser" class="form-control-custom" style="padding-left: 38px;"
                        placeholder="Cari nama atau username..."
                        value="{{ request('cari') }}">
                </div>
            </form>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form method="GET" action="{{ route('ketua.kelola-user') }}" id="formFilterDropdown">
                @if(request('cari'))
                    <input type="hidden" name="cari" value="{{ request('cari') }}">
                @endif
                <div class="d-flex gap-2">
                    <select class="form-select-custom" name="role" id="filterRole" onchange="this.form.submit()" style="width:155px;">
                        <option value="">Semua Role</option>
                        <option value="pengurus" {{ request('role') == 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                        <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas Input</option>
                    </select>
                    <select class="form-select-custom" name="status" id="filterStatus" onchange="this.form.submit()" style="width:145px;">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </form>

            <button type="button"
                class="btn-custom btn-custom-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahUser">
                <i class="fas fa-user-plus me-1"></i> Tambah User
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tabelUser">
            <thead>
                <tr>
                    <th style="width:55px;">No</th>
                    <th>User</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="width:145px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                @php
                    $avatarStyle = match($user->role) {
                        'admin'    => 'background:#E8F5E9; color:#348E38;',
                        'pengurus' => 'background:#fef3c7; color:#b45309;',
                        default    => 'background:#dcfce7; color:#15803d;',
                    };
                    $inisial = strtoupper(substr($user->name, 0, 1));
                @endphp
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px; height:34px; border-radius:50%; {{ $avatarStyle }} font-weight:700; display:flex; align-items:center; justify-content:center; font-size:0.82rem; flex-shrink:0;">
                                {{ $inisial }}
                            </div>
                            <div style="font-weight:600; color:var(--dark); font-size:0.875rem;">{{ $user->username }}</div>
                        </div>
                    </td>
                    <td><code style="font-size:0.82rem; color:#0F4229; background:#F4F6F5; padding:0.2rem 0.45rem; border-radius:6px;">{{ $user->username ?? '-' }}</code></td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="badge-table info">Admin</span>
                        @elseif($user->role == 'pengurus')
                            <span class="badge-table purple">Pengurus</span>
                        @else
                            <span class="badge-table success">Petugas Input</span>
                        @endif
                    </td>
                    <td>
                        @if($user->status == 'aktif')
                            <span class="badge-table success">Aktif</span>
                        @else
                            <span class="badge-table failed">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->role != 'admin')
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="table-btn-action btn-edit" title="Edit"
                                    data-id="{{ $user->id }}"
                                    data-username="{{ $user->username }}"
                                    data-role="{{ $user->role }}"
                                    data-status="{{ $user->status }}">
                                    <i class="fas fa-pencil-alt" style="font-size:0.8rem;"></i>
                                </button>

                                <form method="POST" action="{{ route('ketua.kelola-user.toggle-status', $user) }}" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="table-btn-action"
                                        title="{{ $user->status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if($user->status == 'aktif')
                                            <i class="fas fa-toggle-on" style="color:#348E38; font-size:0.9rem;"></i>
                                        @else
                                            <i class="fas fa-toggle-off text-muted" style="font-size:0.9rem;"></i>
                                        @endif
                                    </button>
                                </form>

                                <button type="button" class="table-btn-action delete btn-hapus" title="Hapus"
                                    data-id="{{ $user->id }}"
                                    data-username="{{ $user->username }}">
                                    <i class="fas fa-trash-alt" style="font-size:0.8rem;"></i>
                                </button>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-ph">
                        <i class="fas fa-users fa-2x mb-2 d-block opacity-50"></i>
                        Belum ada data user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        @if($users->total() > 0)
            <span class="table-pagination-info">
                Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
            </span>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0 gap-1">
                    <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link border-0" href="{{ $users->previousPageUrl() ?: '#' }}"><i class="bi bi-chevron-left"></i></a>
                    </li>
                    @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                        <a class="page-link border-0" href="{{ $url }}">{{ $page }}</a>
                    </li>
                    @endforeach
                    <li class="page-item {{ !$users->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link border-0" href="{{ $users->nextPageUrl() ?: '#' }}"><i class="bi bi-chevron-right"></i></a>
                    </li>
                </ul>
            </nav>
        @else
            <span class="table-pagination-info">Menampilkan 0 user</span>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0 gap-1"></ul>
            </nav>
        @endif
    </div>
</div>


<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalTambahUserLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    <i class="fas fa-user-plus text-primary fs-5"></i>
                    <span>Tambah User Baru</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('ketua.kelola-user.store') }}">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label for="tambahUsername" class="form-label-custom">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="tambahUsername"
                            class="form-control-custom"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}" required>
                    </div>

                    <div class="col-sm-6">
                        <label for="tambahRole" class="form-label-custom">Role <span class="text-danger">*</span></label>
                        <select name="role" id="tambahRole" class="form-select-custom" required>
                            <option value="">Pilih Role...</option>
                            <option value="pengurus" {{ old('role') == 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                            <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Input</option>
                        </select>
                    </div>

                    <div class="col-sm-6">
                        <label for="tambahPassword" class="form-label-custom">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="tambahPassword"
                            class="form-control-custom"
                            placeholder="Masukkan password" required>
                    </div>

                    <div class="col-sm-6">
                        <label for="tambahPasswordConf" class="form-label-custom">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="tambahPasswordConf"
                            class="form-control-custom"
                            placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">
                        <i class="fas fa-save me-1"></i> Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0 d-flex align-items-center gap-2" style="font-family:'Jost',sans-serif; font-size:1.15rem; font-weight:700; color:var(--dark);">
                    <i class="fas fa-user-edit text-primary fs-5"></i>
                    <span>Edit Data User</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="formEditUser">
                @csrf @method('PUT')
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="editUsername" class="form-label-custom">Username</label>
                        <input type="text" name="username" id="editUsername" class="form-control-custom" required>
                    </div>
                    <div class="col-12">
                        <label for="editRole" class="form-label-custom">Role</label>
                        <select name="role" id="editRole" class="form-select-custom" required>
                            <option value="pengurus">Pengurus</option>
                            <option value="petugas">Petugas Input</option>
                        </select>
                    </div>
                    <div class="col-12 pt-2 border-top">
                        <label class="form-label-custom">Password Baru</label>
                        <input type="password" name="password" class="form-control-custom" placeholder="Password baru">
                        <small class="text-muted d-block mt-1" style="font-size:0.78rem;">Kosongkan jika tidak ingin mengganti password</small>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalHapusUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 390px;">
        <div class="modal-content modal-card-custom text-center">
            <div class="d-inline-flex align-items-center justify-content-center mx-auto mb-3"
                style="width:56px; height:56px; border-radius:50%; background:rgba(245, 158, 11, 0.12); color:#F59E0B; font-size:1.5rem;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h5 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); font-size:1.1rem;">Hapus User?</h5>
            <p class="small text-muted mb-4">User <b id="hapusUsername"></b> akan dihapus dari sistem. Tindakan ini tidak bisa dibatalkan.</p>
            <form method="POST" id="formHapusUser">
                @csrf @method('DELETE')
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom" style="background-color:#EF4444; color:#fff;">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.dataset.id;

            document.getElementById('editUsername').value = this.dataset.username;
            document.getElementById('editRole').value = this.dataset.role;

            var baseUrl = "{{ url('ketua/kelola-user') }}";
            document.getElementById('formEditUser').action = baseUrl + '/' + id;

            new bootstrap.Modal(document.getElementById('modalEditUser')).show();
        });
    });

    document.querySelectorAll('.btn-hapus').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.dataset.id;
            var username = this.dataset.username;

            document.getElementById('hapusUsername').innerText = username;

            var baseUrl = "{{ url('ketua/kelola-user') }}";
            document.getElementById('formHapusUser').action = baseUrl + '/' + id;

            new bootstrap.Modal(document.getElementById('modalHapusUser')).show();
        });
    });

    var timer;
    document.getElementById('cariUser').addEventListener('keyup', function() {
        clearTimeout(timer);
        var val = this.value;
        timer = setTimeout(function() {
            document.getElementById('formFilter').submit();
        }, 500);
    });

    @if($errors->any() && old('username'))
    window.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('modalTambahUser')).show();
    });
    @endif
</script>
@endpush

