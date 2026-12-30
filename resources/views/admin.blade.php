@extends('layouts.app')
@section('title', 'PayUp - Admin Page')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/adminpage.css') }}">
@endpush
@section('content')

    <main class="admin-content">

        <!-- Header Dashboard -->
        <div class="dashboard-header">
            <div>
                <h2 class="dashboard-title">Dashboard</h2>
                <p class="dashboard-subtitle">Ringkasan penggajian dan aktivitas karyawan PayUp</p>
            </div>
            <span class="period-badge">Periode: Desember 2026</span>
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

        <!-- Tabel Penggajian Terbaru -->
        <div class="dashboard-table-card">
            <div class="dashboard-table-head">
                <h2 class="dashboard-table-title">Penggajian Terbaru</h2>
                <a href="{{ url('/penggajian') }}" class="link-see-all">Lihat semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table dashboard-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Jabatan</th>
                            <th>Gaji Bersih</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penggajianTerbaru ?? [] as $row)
                            <tr>
                                <td>
                                    <span class="emp-name">{{ $row->karyawan->nama_karyawan ?? '-' }}</span>
                                    <span class="emp-sub">{{ $row->karyawan->nomor_induk ?? '' }}</span>
                                </td>
                                <td>{{ $row->karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                                <td class="nominal">Rp {{ number_format($row->gaji_bersih, 0, ',', '.') }}</td>
                                <td>
                                    <span
                                        class="status-pill {{ $row->status === 'dibayar' ? 'status-dibayar' : 'status-pending' }}">
                                        {{ $row->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">
                                    Belum ada data penggajian untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

@endsection