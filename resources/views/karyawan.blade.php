@extends('layouts.app')
@section('title', 'PayUp - Data Karyawan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <style>
        .btn-delete-icon {
            background: transparent;
            border: none;
            padding: 6px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.18s ease;
        }

        .btn-delete-icon:hover {
            background-color: #fee2e2;
        }

        .trash-icon {
            width: 18px;
            height: 18px;
            object-fit: contain;
        }

        .emp-link {
            color: var(--payup-slate);
            text-decoration: none;
        }

        .emp-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }
    </style>
@endpush
@section('content')
    <main>
        <div class="list-page">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="list-title mb-1">Data Karyawan</h2>
                    <p class="list-subtitle mb-0">Daftar karyawan, jabatan, akun login, dan tanggal masuk</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill total-badge">Total: {{ $daftar_karyawan->count() }} Karyawan</span>
                    <button type="button" class="btn btn-save" data-bs-toggle="modal" data-bs-target="#tambahAkunModal">
                        + Tambah Akun
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ url('/karyawan') }}" class="mb-3">
                <input type="search" name="cari" value="{{ $cari ?? '' }}" class="form-control payup-field"
                    placeholder="Cari nomor induk atau nama karyawan... (tekan Enter)">
            </form>

            <div class="table-responsive list-table-wrap">
                <table class="table table-hover align-middle mb-0 list-table">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nomor Induk</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Username</th>
                            <th>Alamat</th>
                            <th>Nomor Telp</th>
                            <th>Tanggal Masuk</th>
                            <th class="ps-3" style="width: 56px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftar_karyawan as $k)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $k->nomor_induk }}</td>
                                <td class="fw-bold">
                                    <a href="{{ route('karyawan.showProfile', $k->id_karyawan) }}" class="emp-link">
                                        {{ $k->nama_karyawan }}
                                    </a>
                                </td>
                                <td>{{ $k->nama_jabatan }}</td>
                                <td>{{ $k->username ?? '-' }}</td>
                                <td>{{ $k->alamat ?? '-' }}</td>
                                <td>{{ $k->no_telepon ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($k->tanggal_masuk)->format('d-m-Y') }}</td>
                                <td class="ps-3">
                                    <form action="{{ route('karyawan.delete', $k->id_karyawan) }}" method="POST" class="m-0"
                                        onsubmit="return confirm('Yakin ingin menghapus {{ $k->nama_karyawan }} beserta akunnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-icon" title="Hapus karyawan">
                                            <img src="{{ asset('Assets/trash.png') }}" alt="Hapus" class="trash-icon">
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-secondary py-4">Belum ada data karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Akun Karyawan -->
        <div class="modal fade" id="tambahAkunModal" tabindex="-1" aria-labelledby="tambahAkunModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content list-modal">
                    <form action="{{ url('/registerAkunBaru') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="karyawan">
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="modal-title fw-bold" id="tambahAkunModalLabel">Tambah Akun Karyawan</h5>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body pt-3">
                            @if ($errors->any())
                                <div class="alert alert-danger py-2">
                                    <ul class="mb-0 ps-3 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-sm-5">
                                    <label for="nomor_induk" class="form-label small fw-semibold">Nomor Induk</label>
                                    <input type="text" class="form-control payup-field" id="nomor_induk" name="nomor_induk"
                                        value="{{ old('nomor_induk') }}" maxlength="20" placeholder="EMP-001" required>
                                </div>
                                <div class="col-12 col-sm-7">
                                    <label for="nama_karyawan" class="form-label small fw-semibold">Nama Karyawan</label>
                                    <input type="text" class="form-control payup-field" id="nama_karyawan"
                                        name="nama_karyawan" value="{{ old('nama_karyawan') }}" maxlength="100"
                                        placeholder="Nama lengkap" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-sm-6">
                                    <label for="alamat" class="form-label small fw-semibold">Alamat</label>
                                    <input type="text" class="form-control payup-field" id="alamat" name="alamat"
                                        value="{{ old('alamat') }}" maxlength="255" placeholder="Alamat">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="no_telepon" class="form-label small fw-semibold">No. Telp</label>
                                    <input type="tel" class="form-control payup-field" id="no_telepon" name="no_telepon"
                                        value="{{ old('no_telepon') }}" maxlength="15" placeholder="0xxxxxxxxxxx">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-sm-7">
                                    <label for="id_jabatan" class="form-label small fw-semibold">Jabatan</label>
                                    <select class="form-select payup-field" id="id_jabatan" name="id_jabatan" required>
                                        <option value="" disabled selected data-gaji="">Pilih jabatan</option>
                                        @isset($jabatanList)
                                            @foreach ($jabatanList as $j)
                                                <option value="{{ $j->id_jabatan }}" data-gaji="{{ $j->gaji_pokok }}"
                                                    @selected(old('id_jabatan') == $j->id_jabatan)>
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

                            <div class="mb-3">
                                <label for="tanggal_masuk" class="form-label small fw-semibold">Tanggal Masuk</label>
                                <input type="date" class="form-control payup-field" id="tanggal_masuk" name="tanggal_masuk"
                                    value="{{ old('tanggal_masuk') }}" required>
                            </div>

                            <div class="row g-3 mb-1">
                                <div class="col-12 col-sm-6">
                                    <label for="username" class="form-label small fw-semibold">Username</label>
                                    <input type="text" class="form-control payup-field" id="username" name="username"
                                        value="{{ old('username') }}" maxlength="50" placeholder="Username login" required>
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
    </main>
@endsection

@section('JS')
    <script>
        const jabatanSelect = document.getElementById('id_jabatan');
        const gajiPreview = document.getElementById('gaji_pokok_preview');

        if (jabatanSelect && gajiPreview) {
            const updatePreview = () => {
                const selected = jabatanSelect.options[jabatanSelect.selectedIndex];
                const gaji = selected ? Number(selected.dataset.gaji || 0) : 0;
                gajiPreview.value = gaji > 0 ? 'Rp ' + gaji.toLocaleString('id-ID') : '';
            };
            jabatanSelect.addEventListener('change', updatePreview);
            updatePreview();
        }
    </script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('tambahAkunModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
@endsection