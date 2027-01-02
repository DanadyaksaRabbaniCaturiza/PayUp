@extends('layouts.app')
@section('title', 'PayUp - Dashboard')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush
@section('content')
    <main class="admin-content">
        <!-- Header Dashboard -->
        <div class="dashboard-header">
            <div>
                <h2 class="dashboard-title">Dashboard</h2>
                <p class="dashboard-subtitle">Ringkasan penggajian dan aktivitas karyawan PayUp</p>
            </div>
        </div>

        <!-- 4 KPI Cards (2x2) -->
        <div class="kpi-grid">
            <div class="kpi-card">
                <p class="kpi-label">Total Karyawan</p>
                <p class="kpi-value">{{ $totalKaryawan ?? 0 }}</p>
                <p class="kpi-sub">Aktif terdaftar</p>
            </div>
            <div class="kpi-card">
                <p class="kpi-label">Total Penggajian</p>
                <p class="kpi-value">Rp {{ number_format($totalPayroll ?? 0, 0, ',', '.') }}</p>
                <p class="kpi-sub">Estimasi bulan ini</p>
            </div>
            <div class="kpi-card">
                <p class="kpi-label">Sudah Dibayar</p>
                <p class="kpi-value paid">{{ $jumlahDibayar ?? 0 }}</p>
                <p class="kpi-sub">Rp {{ number_format($nominalDibayar ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="kpi-card">
                <p class="kpi-label">Menunggu Proses</p>
                <p class="kpi-value pending">{{ $jumlahPending ?? 0 }}</p>
                <p class="kpi-sub">Rp {{ number_format($nominalPending ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Data Penggajian -->
        <div class = "my-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h2 class="dashboard-table-title mb-1">Data Penggajian</h2>
                    <p class="list-subtitle mb-0">Kelola gaji bulanan, lembur, potongan absen, dan status
                        pembayaran</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-save" data-bs-toggle="modal"
                        data-bs-target="#tambahPenggajianModal">
                        + Tambah Penggajian
                    </button>
                </div>
            </div>

            <!-- Baris Pencarian & Filter -->
            <form method="GET" action="{{ url('/admin') }}" class="filter-bar">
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
                                    <form action="{{ route('penggajian.delete', $g->id_penggajian) }}" method="POST"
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
                    <form action="{{ url('/admin') }}" method="POST">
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
                                                data-tunjangan="{{ $k->tunjangan_jabatan }}"
                                                data-masuk="{{ $k->tanggal_masuk }}" @selected(old('id_karyawan') == $k->id_karyawan)>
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
                                        name="hari_absen" value="{{ old('hari_absen', 0) }}" min="0"
                                        max="26" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-2">
                                <div class="col-12">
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
        const karyawanSelect = document.getElementById('id_karyawan');
        const bulanSelect = document.getElementById('periode_bulan');
        const tahunInput = document.getElementById('periode_tahun');
        const jamLemburInput = document.getElementById('jam_lembur');
        const hariAbsenInput = document.getElementById('hari_absen');
        const estimasiEl = document.getElementById('estimasiGaji');

        function updateEstimate() {
            if (!karyawanSelect || !estimasiEl) return;

            const opt = karyawanSelect.options[karyawanSelect.selectedIndex];
            const pokok = Number(opt?.dataset.pokok || 0);
            const tunjJabatan = Number(opt?.dataset.tunjangan || 0);

            let tunjMasaKerja = 0;
            if (opt?.dataset.masuk) {
                const masuk = new Date(opt.dataset.masuk);
                const bulan = Number(bulanSelect.value);
                const tahun = Number(tahunInput.value);
                const akhirPeriode = new Date(tahun, bulan, 0);
                let years = akhirPeriode.getFullYear() - masuk.getFullYear();
                const m = akhirPeriode.getMonth() - masuk.getMonth();
                if (m < 0 || (m === 0 && akhirPeriode.getDate() < masuk.getDate())) years--;

                if (years >= 5) tunjMasaKerja = 500000;
                else if (years >= 3) tunjMasaKerja = 300000;
                else if (years >= 1) tunjMasaKerja = 150000;
            }

            const jamLembur = Math.min(Number(jamLemburInput.value || 0), 40);
            const upahLembur = Math.round(jamLembur * (pokok / 173) * 1.5);
            const potongan = Number(hariAbsenInput.value || 0) * 150000;
            const bersih = pokok + tunjJabatan + tunjMasaKerja + upahLembur - potongan;

            estimasiEl.textContent = 'Rp ' + Math.max(0, bersih).toLocaleString('id-ID');
        }

        [karyawanSelect, bulanSelect].forEach(el => el?.addEventListener('change', updateEstimate));
        [tahunInput, jamLemburInput, hariAbsenInput].forEach(el => el?.addEventListener('input', updateEstimate));
        updateEstimate();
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
