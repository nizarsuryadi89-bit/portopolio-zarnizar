@extends('pembelajaran.plb.layout')

@section('title', 'LKPD Digital Bab 6 (Tabel 6.1–6.13) — Zarnizar Learning PLB')
@section('meta_description', 'Lembar Kerja Peserta Didik (LKPD) Digital Bab 6 Praktik Lintas Bidang Informatika Kelas XII SMA Negeri 4 Tasikmalaya: Tabel 6.1 hingga Tabel 6.13 siap isi di HP dan cetak PDF.')

@section('content')
<div id="plb-lkpd-page" class="py-4 py-lg-5">
    <div class="container">

        <!-- Print Header -->
        <div class="zl-print-header d-none">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 fw-bold mb-0">LKPD BAB 6 — PRAKTIK LINTAS BIDANG (PLB)</h1>
                    <div class="small">Informatika Kelas XII Semester Genap • SMA Negeri 4 Tasikmalaya</div>
                    <div class="small text-muted">Guru Pengampu: {{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }} • TA {{ $meta['tahun_ajaran'] ?? '2026/2027' }}</div>
                </div>
                <div class="text-end">
                    <div class="fw-bold">Zarnizar Learning</div>
                    <div class="small text-muted">zarnizar.com/pembelajaran/plb</div>
                </div>
            </div>
        </div>

        <!-- Top Controls -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 zl-no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembelajaran.plb.index') }}" class="text-decoration-none">Beranda PLB</a></li>
                    <li class="breadcrumb-item active fw-bold" aria-current="page">LKPD Digital (Tabel 6.1–6.13)</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="plb-lkpd-save-badge" class="zl-badge zl-badge-primary">
                    <i class="bi bi-device-ssd"></i> Auto-Save Aktif
                </span>
                <button type="button" id="plb-print-lkpd" class="zl-btn zl-btn-primary btn-sm">
                    <i class="bi bi-printer-fill"></i> Cetak LKPD / Simpan PDF
                </button>
            </div>
        </div>

        <!-- Intro & Identitas Proyek -->
        <div class="zl-card p-4 bg-white mb-4">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="zl-badge zl-badge-dark">Dokumen Proyek Kelompok</span>
                <span class="zl-badge zl-badge-success">Sesuai Buku Paket Hal. 182–198</span>
            </div>
            <h1 class="h3 fw-bold text-dark mb-2">LKPD Digital Bab 6: Praktik Lintas Bidang</h1>
            <p class="small text-secondary mb-3">Isi seluruh formulir di bawah ini langsung dari HP. Setiap ketikan tersimpan otomatis di browser perangkat ini, lalu klik <strong>Cetak LKPD / Simpan PDF</strong> saat siap dikumpulkan ke guru.</p>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Nama Kelompok / Kelas</label>
                    <input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="kelompok" placeholder="Contoh: Kelompok 02 — XII-3">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Pilihan Sub-Tema</label>
                    <select class="form-select form-select-sm plb-lkpd-input" data-lkpd-field="subtema">
                        <option value="Sub-Tema A: Digitalisasi UMKM Sekitar">Sub-Tema A: Digitalisasi UMKM Sekitar</option>
                        <option value="Sub-Tema B: Riset Mini & Pemetaan Kesiapan Kuliah/Kerja">Sub-Tema B: Riset Mini & Pemetaan Kesiapan Kuliah/Kerja</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Judul Spesifik Proyek</label>
                    <input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="judul_proyek" placeholder="Contoh: Kasir Digital Kantin Bu Tati">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Link Folder Google Drive (Viewer)</label>
                    <input type="url" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="link_drive" placeholder="https://drive.google.com/...">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Link Prototipe Google Forms / Sheets</label>
                    <input type="url" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="link_sheets" placeholder="https://docs.google.com/spreadsheets/...">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Link Website Mini / Blog (Canva/Blogspot)</label>
                    <input type="url" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="link_web" placeholder="https://...my.canva.site">
                </div>
            </div>
        </div>

        <!-- TABEL 6.1: CATATAN ARAHAN GURU -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-journal-text"></i> Tabel 6.1 — Catatan Arahan Guru (Hal. 182)</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Tanggal Pengarahan</label>
                    <input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t61_tanggal" placeholder="11 Januari 2027">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold mb-1">Narasumber / Guru Pengampu</label>
                    <input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t61_guru" value="{{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }}">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold mb-1">Deskripsi Kegiatan & Hal yang Perlu Dipersiapkan</label>
                    <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t61_catatan" placeholder="Catat arahan penting guru, target sebelum libur Ramadan, dan aturan penilaian..."></textarea>
                </div>
            </div>
        </div>

        <!-- TABEL 6.2 & 6.3: ANGGOTA & 5 PERAN KERJA -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-people-fill"></i> Tabel 6.2 & 6.3 — Susunan Anggota & Peran Kerja (Hal. 183–185)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Nama Anggota</th>
                            <th>Peran (Tabel 6.3)</th>
                            <th>No. HP / WA</th>
                            <th>Alamat Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peranTim as $idx => $p)
                        @php $rowNum = $idx + 1; @endphp
                        <tr>
                            <td class="text-center font-mono">{{ $rowNum }}</td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="anggota_{{ $rowNum }}_nama" placeholder="Nama siswa {{ $rowNum }}"></td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="anggota_{{ $rowNum }}_peran" value="{{ $p['buku'] }} ({{ $p['industri'] }})"></td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="anggota_{{ $rowNum }}_hp" placeholder="08xx..."></td>
                            <td><input type="email" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="anggota_{{ $rowNum }}_email" placeholder="nama@gmail.com"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 6.4: RENCANA KERJA -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-calendar2-week-fill"></i> Tabel 6.4 — Rencana Kerja 4–5 Minggu (Hal. 186)</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>Kegiatan Utama</th>
                            <th style="width: 150px;">Target Minggu</th>
                            <th style="width: 170px;">Penanggung Jawab</th>
                            <th>Catatan Progres</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $kegiatanList = [
                                1 => 'Pencarian data referensi & buat folder Google Drive tim',
                                2 => 'Observasi lapangan UMKM / sebar survei kelas XII & buat Flowchart',
                                3 => 'Membangun Prototipe Database (Google Forms + Sheets + Grafik)',
                                4 => 'Diskusi Prediksi Masa Depan (Tabel 6.5) dibantu AI & cek fakta',
                                5 => 'Membuat Poster Infografis & Publikasi Canva Website / Blog',
                                6 => 'Penyusunan 9 Poin Laporan Akhir (Google Docs)',
                                7 => 'Presentasi / Demo Proyek & Kelengkapan Asesmen Refleksi',
                            ];
                        @endphp
                        @foreach($kegiatanList as $kNum => $kLabel)
                        <tr>
                            <td class="text-center font-mono">{{ $kNum }}</td>
                            <td class="fw-semibold">{{ $kLabel }}</td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="rk_{{ $kNum }}_minggu" placeholder="Minggu ke-{{ min($kNum, 6) }}"></td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="rk_{{ $kNum }}_pj" placeholder="Nama PJ"></td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="rk_{{ $kNum }}_catatan" placeholder="Status / catatan"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 6.6 & 6.7: JURNAL KELOMPOK & REKAMAN AKTIVITAS -->
        <div class="zl-card p-4 bg-white mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 fw-bold text-primary mb-0"><i class="bi bi-clock-history"></i> Tabel 6.6 & 6.7 — Jurnal Kelompok & Log Aktivitas (Hal. 189–190)</h2>
                <button type="button" id="plb-add-jurnal-row" class="btn btn-sm btn-outline-primary border-2 zl-no-print">
                    <i class="bi bi-plus-circle"></i> Tambah Baris Aktivitas
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th style="width: 140px;">Hari / Tanggal</th>
                            <th>Nama Aktivitas</th>
                            <th style="width: 150px;">Pelaksana</th>
                            <th>Keterangan / Hasil</th>
                            <th style="width: 55px;" class="zl-no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="plb-jurnal-tbody"></tbody>
                </table>
            </div>
        </div>

        <!-- TABEL 6.5, TABEL 6.8 & CHECKLIST 9 POIN LAPORAN (HAL. 188-192) -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-2"><i class="bi bi-file-earmark-check-fill"></i> Tabel 6.5, Tabel 6.8 & Checklist 9 Poin Laporan Akhir (Hal. 188–192)</h2>
            <p class="small text-secondary mb-3">Pastikan Laporan Akhir (Google Docs), Presentasi & Infografis/Web Mini (<strong>Tabel 6.8</strong>), serta Prediksi Masa Depan (<strong>Tabel 6.5</strong>) telah lengkap:</p>
            @php
                $laporanItems = [
                    '1. Deskripsi umum proyek & latar belakang masalah',
                    '2. Data yang diperoleh (data primer UMKM/survei & referensi)',
                    '3. Cara menganalisis data (rumus Google Sheets & grafik)',
                    '4. Temuan masalah di lapangan & solusi yang diambil',
                    '5. Proses desain Flowchart & pengembangan prototipe',
                    '6. Rencana tindak lanjut & prediksi masa depan (Tabel 6.5)',
                    '7. Tangkapan layar / desain prototipe & link publikasi web',
                    '8. Saran & catatan transparansi penggunaan AI',
                    '9. Lampiran (Jurnal, Asesmen Kelompok/Pribadi/Teman & Refleksi)',
                ];
            @endphp
            <div class="row g-2 mb-3">
                @foreach($laporanItems as $lIdx => $lTxt)
                <div class="col-md-6">
                    <label class="d-flex align-items-start gap-2 p-2 bg-light rounded-2 border small">
                        <input type="checkbox" class="mt-1" data-lkpd-field="lap_check_{{ $lIdx }}">
                        <span>{{ $lTxt }}</span>
                    </label>
                </div>
                @endforeach
            </div>
            <div>
                <label class="form-label small fw-bold mb-1">Ringkasan Hasil Diskusi Prediksi Masa Depan (Tabel 6.5) & Transparansi AI</label>
                <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t65_prediksi" placeholder="Tuliskan prediksi berbasis data kelompok Anda serta bagian apa yang dibantu AI dan bagaimana tim memverifikasinya..."></textarea>
            </div>
        </div>

        <!-- TABEL 6.9, 6.10, 6.11: ASESMEN KELOMPOK, PRIBADI & TEMAN -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-clipboard2-check-fill"></i> Tabel 6.9, 6.10 & 6.11 — Asesmen Kelompok, Pribadi & Teman (Hal. 194–196)</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold mb-1">Tabel 6.9 (Asesmen Kelompok): Pengalaman, Kendala & Rencana Perbaikan</label>
                    <textarea rows="4" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t69_kelompok" placeholder="1. Pengalaman kelompok: ...&#10;2. Kendala yang dihadapi: ...&#10;3. Perbaikan ke depan: ..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold mb-1">Tabel 6.10 (Asesmen Pribadi): Pengalaman, Kendala & Tindak Lanjut Saya</label>
                    <textarea rows="4" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t610_pribadi" placeholder="Nama Siswa: ...&#10;1. Pengalaman saya: ...&#10;2. Kendala saya: ...&#10;3. Yang akan saya tingkatkan: ..."></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold mb-1">Tabel 6.11 (Asesmen Teman Satu Kelompok — Kualitatif & Santun)</label>
                    <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t611_teman" placeholder="Contoh: [Nama Teman 1] aktif mengolah rumus Sheets, perlu lebih disiplin isi jurnal. [Nama Teman 2] ..."></textarea>
                </div>
            </div>
        </div>

        <!-- TABEL 6.12 & 6.13: REFLEKSI & KETERKAITAN ELEMEN INFORMATIKA -->
        <div class="zl-card p-4 bg-white mb-4">
            <h2 class="h5 fw-bold text-primary mb-3"><i class="bi bi-diagram-3-fill"></i> Tabel 6.12 & 6.13 — Refleksi & Keterkaitan Elemen Informatika (Hal. 196–198)</h2>
            <div class="mb-3">
                <label class="form-label small fw-bold mb-1">Tabel 6.12 — Refleksi Pribadi (Manfaat Proyek untuk Kuliah / Kerja Setelah Lulus)</label>
                <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t612_refleksi" placeholder="Bagian mana yang paling menyenangkan dan paling bermanfaat untuk rencana kuliah atau kerja Anda setelah lulus?"></textarea>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 240px;">Elemen Pengetahuan (Tabel 6.13)</th>
                            <th>Relasi atau Keterkaitan Terhadap Proyek Kelompok Anda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $elemenList = [
                                'bk' => 'Berpikir Komputasional (BK)',
                                'tik' => 'Teknologi Informasi dan Komunikasi (TIK)',
                                'sk' => 'Sistem Komputer (SK)',
                                'jki' => 'Jaringan Komputer / Internet (JKI)',
                                'ad' => 'Analisis Data (AD)',
                                'ap' => 'Algoritma dan Pemrograman (AP)',
                                'dsi' => 'Dampak Sosial Informatika (DSI)',
                                'lain' => 'Bidang Lainnya (Ekonomi/UMKM/BK/Karier)',
                            ];
                        @endphp
                        @foreach($elemenList as $eKey => $eLabel)
                        <tr>
                            <td class="fw-semibold">{{ $eLabel }}</td>
                            <td><input type="text" class="form-control form-control-sm plb-lkpd-input" data-lkpd-field="t613_{{ $eKey }}" placeholder="Jelaskan keterkaitan {{ $eLabel }} pada proyek Anda..."></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
