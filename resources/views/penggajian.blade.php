@extends('layouts.app')
@section('title', 'PayUp - Data Penggajian')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <style>
        .filter-bar {
            display: grid;
            grid-template-columns: 1fr 160px 115px 150px auto;
            gap: 10px;
            margin-bottom: 18px;
        }

        .emp-link {
            color: var(--payup-slate);
            font-weight: 700;
            text-decoration: none;
            display: block;
        }

        .emp-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        .emp-sub {
            font-size: 12px;
            color: var(--payup-slate-soft);
            display: block;
        }

        .money-deduct {
            color: #dc2626;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .money-net {
            color: #15803d;
            font-weight: 700;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .status-btn {
            border: none;
            border-radius: 9999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .status-btn:hover {
            opacity: 0.85;
        }

        .status-dibayar {
            background-color: #e6f6ee;
            color: #166534;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .estimate-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            background-color: #f2f7fb;
            border: 1px solid var(--payup-border);
            border-radius: 10px;
            margin-top: 8px;
        }

        .estimate-value {
            font-size: 16px;
            font-weight: 800;
            color: #15803d;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 991.98px) {
            .filter-bar {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .filter-bar {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
@section('content')
    <main>
        <div class="list-page">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="list-title mb-1">Data Penggajian</h2>
                    <p class="list-subtitle mb-0">Kelola gaji bulanan, lembur, potongan absen, dan status
                        pembayaran</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill total-badge">Total: {{ $daftar_penggajian->count() }}
                        Data</span>
                    <button type="button" class="btn btn-save" data-bs-toggle="modal"
                        data-bs-target="#tambahPenggajianModal">
                        + Proses Gaji
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Baris Pencarian & Filter -->
            <form method="GET" action="{{ url('/penggajian') }}" class="filter-bar">
                <input type="search" name="cari" value="{{ $cari ?? '' }}" class="form-control payup-field"
                    placeholder="Cari nomor induk atau nama karyawan...">

                <select name="bulan" class="form-select payup-field">
                    <option value="">Semua Bulan</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected(($bulan ?? '') == $m)>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>

                <select name="tahun" class="form-select payup-field">
                    <option value="">Tahun</option>
                    @for ($y = 2024; $y <= 2027; $y++)
                        <option value="{{ $y }}" @selected(($tahun ?? '') == $y)>{{ $y }}</option>
                    @endfor
                </select>

                <select name="status" class="form-select payup-field">
                    <option value="">Semua Status</option>
                    <option value="dibayar" @selected(($status ?? '') === 'dibayar')>Dibayar</option>
                    <option value="pending" @selected(($status ?? '') === 'pending')>Pending</option>
                </select>

                <button type="submit" class="btn btn-save">Filter</button>
            </form>

            <!-- Tabel Penggajian -->
            <div class="table-responsive list-table-wrap">
                <table class="table table-hover align-middle mb-0 list-table">
                    <thead>
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Karyawan</th>
                            <th>Periode</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Lembur</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                            <th>Status</th>
                            <th class="pe-3" style="width: 52px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftar_penggajian as $g)
                            @php
                                $namaBulan = \Carbon\Carbon::create()->month($g->periode_bulan)->translatedFormat('M');
                                $totalTunjangan = $g->tunjangan_jabatan + $g->tunjangan_masa_kerja;
                            @endphp
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>
                                <td>
                                    <a href="{{ route('karyawan.showProfile', $g->id_karyawan) }}" class="emp-link">
                                        {{ $g->nama_karyawan }}
                                    </a>
                                    <span class="emp-sub">{{ $g->nomor_induk }} &bull; {{ $g->nama_jabatan }}</span>
                                </td>
                                <td class="nominal fw-semibold">
                                    {{ $namaBulan }}
                                    {{ $g->periode_tahun }}</td>
                                <td class="nominal">Rp {{ number_format($g->gaji_pokok, 0, ',', '.') }}</td>
                                <td class="nominal">Rp {{ number_format($totalTunjangan, 0, ',', '.') }}</td>
                                <td class="nominal">
                                    Rp {{ number_format($g->upah_lembur, 0, ',', '.') }}
                                    @if ($g->jam_lembur > 0)
                                        <span class="emp-sub">{{ $g->jam_lembur }} jam</span>
                                    @endif
                                </td>
                                <td class="money-deduct">
                                    {{ $g->potongan_absen > 0 ? '-Rp ' . number_format($g->potongan_absen, 0, ',', '.') : 'Rp 0' }}
                                    @if ($g->hari_absen > 0)
                                        <span class="emp-sub">{{ $g->hari_absen }} hari</span>
                                    @endif
                                </td>
                                <td class="money-net">Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ Route('status.change', $g->id_penggajian) }}" method="POST"
                                        class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="status-btn {{ $g->status === 'dibayar' ? 'status-dibayar' : 'status-pending' }}"
                                            title="Klik untuk ubah status">
                                            {{ $g->status }}
                                        </button>
                                    </form>
                                </td>
                                <td class="pe-3">
                                    <form action="{{ url('/penggajian/' . $g->id_penggajian) }}" method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus data penggajian {{ $g->nama_karyawan }} ({{ $namaBulan }} {{ $g->periode_tahun }})?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-icon" title="Hapus penggajian">
                                            <img src="{{ asset('Assets/trash.png') }}" alt="Hapus" class="trash-icon">
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-secondary py-4">Belum ada data
                                    penggajian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah / Proses Penggajian -->
        <div class="modal fade" id="tambahPenggajianModal" tabindex="-1" aria-labelledby="tambahPenggajianModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content list-modal">
                    <form action="{{ url('/penggajian') }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="modal-title fw-bold" id="tambahPenggajianModalLabel">Proses Penggajian</h5>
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

                            <div class="mb-3">
                                <label for="id_karyawan" class="form-label small fw-semibold">Karyawan</label>
                                <select class="form-select payup-field" id="id_karyawan" name="id_karyawan" required>
                                    <option value="" disabled selected data-pokok="0" data-tunjangan="0">Pilih
                                        karyawan
                                    </option>
                                    @isset($karyawanList)
                                        @foreach ($karyawanList as $k)
                                            <option value="{{ $k->id_karyawan }}" data-pokok="{{ $k->gaji_pokok }}"
                                                data-tunjangan="{{ $k->tunjangan_jabatan }}" @selected(old('id_karyawan') == $k->id_karyawan)>
                                                {{ $k->nomor_induk }} - {{ $k->nama_karyawan }} ({{ $k->nama_jabatan }})
                                            </option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-7">
                                    <label for="periode_bulan" class="form-label small fw-semibold">Bulan</label>
                                    <select class="form-select payup-field" id="periode_bulan" name="periode_bulan"
                                        required>
                                        @for ($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" @selected(old('periode_bulan', date('n')) == $m)>
                                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-5">
                                    <label for="periode_tahun" class="form-label small fw-semibold">Tahun</label>
                                    <input type="number" class="form-control payup-field" id="periode_tahun"
                                        name="periode_tahun" value="{{ old('periode_tahun', date('Y')) }}"
                                        min="2020" max="2100" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label for="jam_lembur" class="form-label small fw-semibold">Jam Lembur</label>
                                    <input type="number" class="form-control payup-field calc-trigger" id="jam_lembur"
                                        name="jam_lembur" value="{{ old('jam_lembur', 0) }}" min="0" required>
                                </div>
                                <div class="col-6">
                                    <label for="hari_absen" class="form-label small fw-semibold">Hari Absen</label>
                                    <input type="number" class="form-control payup-field calc-trigger" id="hari_absen"
                                        name="hari_absen" value="{{ old('hari_absen', 0) }}" min="0" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-7">
                                    <label for="tunjangan_masa_kerja" class="form-label small fw-semibold">Tunj.
                                        Masa
                                        Kerja</label>
                                    <input type="number" class="form-control payup-field calc-trigger"
                                        id="tunjangan_masa_kerja" name="tunjangan_masa_kerja"
                                        value="{{ old('tunjangan_masa_kerja', 0) }}" min="0" required>
                                </div>
                                <div class="col-5">
                                    <label for="status" class="form-label small fw-semibold">Status</label>
                                    <select class="form-select payup-field" id="status" name="status" required>
                                        <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending
                                        </option>
                                        <option value="dibayar" @selected(old('status') === 'dibayar')>Dibayar</option>
                                    </select>
                                </div>
                            </div>

                            <div class="estimate-box">
                                <span class="small fw-semibold text-secondary">Estimasi Gaji Bersih</span>
                                <span class="estimate-value" id="estimasiGaji">Rp 0</span>
                            </div>
                        </div>

                        <div class="modal-footer border-top-0 pt-2">
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-save">Simpan Gaji</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('JS')
    <script>
        // Sesuaikan tarif lembur & potongan absen dengan rumus di controller Anda
        const TARIF_LEMBUR_PER_JAM = 50000;
        const POTONGAN_PER_HARI_ABSEN = 150000;

        const karyawanSelect = document.getElementById('id_karyawan');
        const jamLemburInput = document.getElementById('jam_lembur');
        const hariAbsenInput = document.getElementById('hari_absen');
        const masaKerjaInput = document.getElementById('tunjangan_masa_kerja');
        const estimasiEl = document.getElementById('estimasiGaji');

        function updateEstimate() {
            if (!karyawanSelect || !estimasiEl) return;
            const opt = karyawanSelect.options[karyawanSelect.selectedIndex];
            const pokok = Number(opt?.dataset.pokok || 0);
            const tunjJabatan = Number(opt?.dataset.tunjangan || 0);
            const tunjMasaKerja = Number(masaKerjaInput.value || 0);
            const upahLembur = Number(jamLemburInput.value || 0) * TARIF_LEMBUR_PER_JAM;
            const potongan = Number(hariAbsenInput.value || 0) * POTONGAN_PER_HARI_ABSEN;
            const bersih = pokok + tunjJabatan + tunjMasaKerja + upahLembur - potongan;

            estimasiEl.textContent = 'Rp ' + Math.max(0, bersih).toLocaleString('id-ID');
        }

        if (karyawanSelect) {
            karyawanSelect.addEventListener('change', updateEstimate);
            document.querySelectorAll('.calc-trigger').forEach(el => el.addEventListener('input', updateEstimate));
            updateEstimate();
        }
    </script>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalEl = document.getElementById('tambahPenggajianModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    new bootstrap.Modal(modalEl).show();
                }
            });
        </script>
    @endif
@endsection
