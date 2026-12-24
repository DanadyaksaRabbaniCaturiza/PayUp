@extends('layouts.app')
@section('title', 'PayUp - Admin Page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/adminpage.css') }}">
@endpush
@section('content')
    <div class="admin-wrapper">
        <div class="admin-shell">
            <nav class="navbar navbar-expand-lg payup-navbar">
                <div class="container-fluid px-0">
                    <a class="navbar-brand payup-logo" href="{{ url('/admin') }}">
                        <span class="pay-text">Pay</span><span class="up-badge">Up</span>
                    </a>

                    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#adminNavbarContent" aria-controls="adminNavbarContent" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="adminNavbarContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ url('/admin') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/jabatan') }}">Jabatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/karyawan') }}">Karyawan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/penggajian') }}">Penggajian</a>
                            </li>
                        </ul>

                        <div
                            class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                            <button type="button" class="btn btn-add-account" data-bs-toggle="modal"
                                data-bs-target="#tambahAkunModal">
                                + Tambah Akun
                            </button>

                            <form action="{{ url('/logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-logout w-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="admin-content">

                @yield('admin_content')
                
            </main>
        </div>
    </div>

    <!-- Modal Tambah Akun Karyawan -->
    <div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content payup-modal">
                <form action="/submit-register" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="karyawan">

                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold" id="tambahAkunModalLabel">Tambah Akun Karyawan</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body pt-3">
                        <!-- nomor_induk & nama_karyawan -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-5">
                                <label for="nomor_induk" class="form-label small fw-semibold">Nomor Induk</label>
                                <input type="text" class="form-control payup-field" id="nomor_induk" name="nomor_induk"
                                    maxlength="20" placeholder="EMP-001" required>
                            </div>
                            <div class="col-12 col-sm-7">
                                <label for="nama_karyawan" class="form-label small fw-semibold">Nama Karyawan</label>
                                <input type="text" class="form-control payup-field" id="nama_karyawan" name="nama_karyawan"
                                    maxlength="100" placeholder="Nama lengkap" required>
                            </div>
                        </div>

                        <!-- Alamat & No. Telp -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="alamat" class="form-label small fw-semibold">Alamat</label>
                                <input type="text" class="form-control payup-field" id="alamat" name="alamat"
                                    maxlength="255" placeholder="Alamat">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="no_telepon" class="form-label small fw-semibold">No. Telp</label>
                                <input type="tel" class="form-control payup-field" id="no_telepon" name="no_telepon"
                                    maxlength="15" placeholder="0xxxxxxxxxxx">
                            </div>
                        </div>

                        <!-- id_jabatan & gaji_pokok (otomatis terisi) -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-7">
                                <label for="id_jabatan" class="form-label small fw-semibold">Jabatan</label>
                                <select class="form-select payup-field" id="id_jabatan" name="id_jabatan" required>
                                    <option value="" disabled selected data-gaji="">Pilih jabatan</option>
                                    @isset($jabatanList)
                                        @foreach ($jabatanList as $j)
                                            <option value="{{ $j->id_jabatan }}" data-gaji="{{ $j->gaji_pokok }}">
                                                {{ $j->nama_jabatan }}
                                            </option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                            <div class="col-12 col-sm-5">
                                <label for="gaji_pokok_preview" class="form-label small fw-semibold">Gaji Pokok</label>
                                <input type="text" class="form-control payup-field bg-light" id="gaji_pokok_preview"
                                    placeholder="Rp 0" readonly>
                            </div>
                        </div>

                        <!-- tanggal_masuk -->
                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label small fw-semibold">Tanggal Masuk</label>
                            <input type="date" class="form-control payup-field" id="tanggal_masuk" name="tanggal_masuk"
                                required>
                        </div>

                        <!-- username & password -->
                        <div class="row g-3 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" class="form-control payup-field" id="username" name="username"
                                    maxlength="50" placeholder="Username login" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password" class="form-control payup-field" id="password" name="password"
                                    placeholder="Password login" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pt-2">
                        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-save">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection

@section('extraJS')
    <script>
        const jabatanSelect = document.getElementById('id_jabatan');
        const gajiPreview = document.getElementById('gaji_pokok_preview');

        if (jabatanSelect && gajiPreview) {
            jabatanSelect.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const gaji = selected ? Number(selected.dataset.gaji || 0) : 0;
                gajiPreview.value = gaji > 0
                    ? 'Rp ' + gaji.toLocaleString('id-ID')
                    : '';
            });
        }
    </script>
@endsection