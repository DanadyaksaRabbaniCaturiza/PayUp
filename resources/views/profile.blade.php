@extends('layouts.app')
@section('title', 'PayUp - Data Karyawan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush
@section('content')
    <main>
        <div class="profile-page">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <!-- Banner Profil -->
            <div class="profile-hero">
                <div>
                    <h2 class="profile-name">{{ $karyawan->nama_karyawan }}</h2>
                    <div class="profile-meta">
                        <span>{{ $karyawan->nomor_induk }}</span>
                        <span>&bull;</span>
                        <span>{{ $karyawan->nama_jabatan ?? '-' }}</span>
                    </div>
                </div>
                <button type="button" class="btn-profile-outline" data-bs-toggle="modal"></button>
                <!-- data-bs-target="#editProfilModal"> -->
                Edit Profil
                </button>
            </div>

            <!-- Grid 2 Kolom -->
            <div class="profile-info-grid">
                <div class="info-card">
                    <h3 class="info-card-title">Informasi Pribadi &amp; Pekerjaan</h3>
                    <div class="info-row">
                        <span class="info-label">Nomor Induk</span>
                        <span class="info-value">{{ $karyawan->nomor_induk }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value">{{ $karyawan->nama_karyawan }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Jabatan</span>
                        <span class="info-value">{{ $karyawan->nama_jabatan ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Masuk</span>
                        <span
                            class="info-value">{{ \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('Y-m-d') }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. Telepon</span>
                        <span class="info-value">{{ $karyawan->no_telepon ?: '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Alamat</span>
                        <span class="info-value">{{ $karyawan->alamat ?: '-' }}</span>
                    </div>
                </div>

                <div class="info-card">
                    <h3 class="info-card-title">Informasi Akun &amp; Gaji</h3>
                    <div class="info-row">
                        <span class="info-label">Username</span>
                        <span class="info-value">{{ $karyawan->username ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Role</span>
                        <span class="info-value">Karyawan</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gaji Pokok</span>
                        <span class="info-value">Rp {{ number_format($karyawan->gaji_pokok ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="info-row mb-3">
                        <span class="info-label">Tunjangan Jabatan</span>
                        <span class="info-value">Rp
                            {{ number_format($karyawan->tunjangan_jabatan ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="salary-total-box">
                        <span class="salary-total-label">Total Gaji Dasar</span>
                        <span class="salary-total-value">
                            Rp
                            {{ number_format(($karyawan->gaji_pokok ?? 0) + ($karyawan->tunjangan_jabatan ?? 0), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Riwayat Penggajian -->
            <div class="payroll-card">
                <div class="payroll-card-head">
                    <h3 class="payroll-card-title">Riwayat Penggajian Saya</h3>
                    @if (session('role') === 'admin')
                        <button type="button" class="btn btn-save" data-bs-toggle="modal">
                            <!-- data-bs-target="#tambahPenggajianModal"> -->
                            + Tambah Penggajian
                        </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table payroll-table align-middle">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jam Lembur</th>
                                <th>Hari Absen</th>
                                <th>Upah Lembur</th>
                                <th>Tunj. Masa Kerja</th>
                                <th>Potongan Absen</th>
                                <th>Gaji Bersih</th>
                                <th>Tgl Proses</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatPenggajian as $g)
                                <tr>
                                    <td class="cell-period">
                                        {{ \Carbon\Carbon::create()->month($g->periode_bulan)->translatedFormat('F') }}
                                        {{ $g->periode_tahun }}
                                    </td>
                                    <td>{{ $g->jam_lembur }} jam</td>
                                    <td>{{ $g->hari_absen }} hari</td>
                                    <td>Rp {{ number_format($g->upah_lembur, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($g->tunjangan_masa_kerja ?? 0, 0, ',', '.') }}</td>
                                    <td class="money-deduct">
                                        {{ $g->potongan_absen > 0 ? '-Rp ' . number_format($g->potongan_absen, 0, ',', '.') : 'Rp 0' }}
                                    </td>
                                    <td class="cell-net">Rp {{ number_format($g->gaji_bersih, 0, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($g->tanggal_proses)->format('Y-m-d') }}</td>
                                    <td>
                                        <span
                                            class="status-pill {{ $g->status === 'dibayar' ? 'status-dibayar' : 'status-pending' }}">
                                            {{ $g->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary py-4">Belum ada riwayat
                                        penggajian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Edit Profil -->
        <div class="modal fade" id="editProfilModal" tabindex="-1" aria-labelledby="editProfilModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content list-modal">
                    <form action="{{ route('karyawan.update', $karyawan->id_karyawan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="modal-title fw-bold" id="editProfilModalLabel">Edit Profil</h5>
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
                                <label for="nama_karyawan" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control payup-field" id="nama_karyawan"
                                    name="nama_karyawan" value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}"
                                    maxlength="100" required>
                            </div>

                            <div class="mb-3">
                                <label for="no_telepon" class="form-label small fw-semibold">No. Telepon</label>
                                <input type="tel" class="form-control payup-field" id="no_telepon" name="no_telepon"
                                    value="{{ old('no_telepon', $karyawan->no_telepon) }}" maxlength="15"
                                    placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label small fw-semibold">Alamat</label>
                                <textarea class="form-control payup-field" id="alamat" name="alamat" rows="2" maxlength="255"
                                    placeholder="Alamat lengkap">{{ old('alamat', $karyawan->alamat) }}</textarea>
                            </div>

                            <hr class="my-3" style="border-color: var(--payup-border);">

                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" class="form-control payup-field" id="username" name="username"
                                    value="{{ old('username', $karyawan->username) }}" maxlength="50" required>
                            </div>

                            <div class="mb-1">
                                <label for="password" class="form-label small fw-semibold">
                                    Password Baru <span class="text-secondary fw-normal">(opsional)</span>
                                </label>
                                <input type="password" class="form-control payup-field" id="password" name="password"
                                    minlength="6" placeholder="Kosongkan jika tidak ingin mengganti password">
                            </div>
                        </div>

                        <div class="modal-footer border-top-0 pt-2">
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-save">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Tambah / Proses Penggajian -->
        <div class="modal fade" id="tambahPenggajianModal" tabindex="-1" aria-labelledby="tambahPenggajianModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content list-modal">
                    <form action="{{ route('penggajianPribadi.create', $karyawan->id_karyawan) }}" method="POST">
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
                                    <option value="{{ $karyawan->id_karyawan }}"
                                        data-pokok="{{ $karyawan->gaji_pokok }}"
                                        data-tunjangan="{{ $karyawan->tunjangan_jabatan }}"
                                        data-masuk="{{ $karyawan->tanggal_masuk }}" @selected(old('id_karyawan', $karyawan->id_karyawan) == $karyawan->id_karyawan)>
                                        {{ $karyawan->nomor_induk }} - {{ $karyawan->nama_karyawan }}
                                        ({{ $karyawan->nama_jabatan }})
                                    </option>
                                </select>
                                <input type="hidden" name="id_karyawan" value="{{ $karyawan->id_karyawan }}">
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
        document.addEventListener('DOMContentLoaded', function() {
            const karyawanSelect = document.getElementById('id_karyawan');
            const bulanSelect = document.getElementById('periode_bulan');
            const tahunInput = document.getElementById('periode_tahun');
            const jamLemburInput = document.getElementById('jam_lembur');
            const hariAbsenInput = document.getElementById('hari_absen');
            const estimasiEl = document.getElementById('estimasiGaji');
            const modalEl = document.getElementById('tambahPenggajianModal');

            function updateEstimate() {
                if (!karyawanSelect || !estimasiEl) return;

                const opt = karyawanSelect.options[karyawanSelect.selectedIndex];
                const pokok = Number(opt?.dataset.pokok || 0);
                const tunjJabatan = Number(opt?.dataset.tunjangan || 0);

                let tunjMasaKerja = 0;
                if (opt?.dataset.masuk) {
                    const masuk = new Date(opt.dataset.masuk);
                    const bulan = Number(bulanSelect?.value || 1);
                    const tahun = Number(tahunInput?.value || new Date().getFullYear());
                    const akhirPeriode = new Date(tahun, bulan, 0);
                    let years = akhirPeriode.getFullYear() - masuk.getFullYear();
                    const m = akhirPeriode.getMonth() - masuk.getMonth();
                    if (m < 0 || (m === 0 && akhirPeriode.getDate() < masuk.getDate())) years--;

                    if (years >= 5) tunjMasaKerja = 500000;
                    else if (years >= 3) tunjMasaKerja = 300000;
                    else if (years >= 1) tunjMasaKerja = 150000;
                }

                const jamLembur = Math.min(Number(jamLemburInput?.value || 0), 40);
                const upahLembur = Math.round(jamLembur * (pokok / 173) * 1.5);
                const potongan = Number(hariAbsenInput?.value || 0) * 150000;
                const bersih = pokok + tunjJabatan + tunjMasaKerja + upahLembur - potongan;

                estimasiEl.textContent = 'Rp ' + Math.max(0, bersih).toLocaleString('id-ID');
            }

            [karyawanSelect, bulanSelect].forEach(el => el?.addEventListener('change', updateEstimate));
            [tahunInput, jamLemburInput, hariAbsenInput].forEach(el => el?.addEventListener('input',
                updateEstimate));

            // Hitung langsung saat halaman selesai dimuat & setiap kali modal dibuka
            updateEstimate();
            modalEl?.addEventListener('shown.bs.modal', updateEstimate);
        });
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
