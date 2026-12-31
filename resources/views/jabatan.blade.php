@extends('layouts.app')
@section('title', 'PayUp - Data Jabatan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
@endpush
@section('content')
    <main>
        <div class="list-page">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="list-title mb-1">Data Jabatan</h2>
                    <p class="list-subtitle mb-0">Daftar jabatan, gaji pokok, dan tunjangan jabatan</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill total-badge">Total: {{ $daftarJabatan->count() }} Jabatan</span>
                    <button type="button" class="btn btn-save" data-bs-toggle="modal" data-bs-target="#tambahJabatanModal">
                        + Tambah Jabatan
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="GET" action="{{ url('/jabatan') }}" class="mb-3">
                <input type="search" name="cari" value="{{ $cari }}" class="form-control payup-field"
                    placeholder="Cari nama jabatan... (tekan Enter)">
            </form>

            <div class="table-responsive list-table-wrap">
                <table class="table table-hover align-middle mb-0 list-table">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Nama Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan Jabatan</th>
                            <th>Total Gaji</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarJabatan as $j)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $j->nama_jabatan }}</td>
                                <td class="nominal">Rp {{ number_format($j->gaji_pokok, 0, ',', '.') }}</td>
                                <td class="nominal">Rp {{ number_format($j->tunjangan_jabatan, 0, ',', '.') }}</td>
                                <td class="nominal">Rp {{ number_format($j->gaji_pokok + $j->tunjangan_jabatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada data jabatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Jabatan -->
        <div class="modal fade" id="tambahJabatanModal" tabindex="-1" aria-labelledby="tambahJabatanModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content list-modal">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold" id="tambahJabatanModalLabel">Tambah Jabatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <form action="{{ url('/jabatan') }}" method="POST">
                        @csrf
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

                            <div class="mb-3">
                                <label for="nama_jabatan" class="form-label small fw-semibold">Nama Jabatan</label>
                                <input type="text" class="form-control payup-field" id="nama_jabatan" name="nama_jabatan"
                                    value="{{ old('nama_jabatan') }}" maxlength="50" required>
                            </div>
                            <div class="mb-3">
                                <label for="gaji_pokok" class="form-label small fw-semibold">Gaji Pokok</label>
                                <input type="number" class="form-control payup-field" id="gaji_pokok" name="gaji_pokok"
                                    value="{{ old('gaji_pokok') }}" min="0" required>
                            </div>
                            <div class="mb-1">
                                <label for="tunjangan_jabatan" class="form-label small fw-semibold">Tunjangan
                                    Jabatan</label>
                                <input type="number" class="form-control payup-field" id="tunjangan_jabatan"
                                    name="tunjangan_jabatan" value="{{ old('tunjangan_jabatan') }}" min="0" required>
                            </div>
                        </div>

                        <div class="modal-footer border-top-0 pt-2">
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-save">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('JS')
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalEl = document.getElementById('tambahJabatanModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
@endsection