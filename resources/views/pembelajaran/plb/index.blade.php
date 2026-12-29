@extends('pembelajaran.plb.layout')

@section('title', 'Zarnizar Learning — Bab 6 Praktik Lintas Bidang (Semester Genap Kelas XII)')
@section('meta_description', 'Pembelajaran Informatika Kelas XII Semester Genap SMAN 4 Tasikmalaya: Bab 6 Praktik Lintas Bidang (UMKM & Riset Kesiapan Kuliah/Kerja), 7 Minggu 35 JP sesuai Kaldik Prov. Jawa Barat 2026/2027, 100% ramah HP.')

@push('structured_data')
@php
    $courseJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => 'Zarnizar Learning — Bab 6 Praktik Lintas Bidang (Semester Genap)',
        'description' => $meta['deskripsi'] ?? '',
        'inLanguage' => 'id-ID',
        'educationalLevel' => 'SMA Kelas XII',
        'url' => route('pembelajaran.plb.index'),
        'provider' => [
            '@type' => 'Person',
            'name' => $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.',
            'url' => route('profil'),
        ],
        'hasPart' => collect($mingguList)->map(fn (array $item): array => [
            '@type' => 'LearningResource',
            'name' => 'Minggu '.$item['nomor'].': '.$item['judul'],
            'description' => $item['ringkasan'],
            'url' => route('pembelajaran.plb.minggu', $item['id']),
            'inLanguage' => 'id-ID',
        ])->values()->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($courseJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="plb-home-dashboard py-4 py-lg-5">
    <div class="container">

        <!-- HERO SECTION -->
        <div class="zl-card p-4 p-md-5 mb-5 bg-white position-relative overflow-hidden">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="zl-badge zl-badge-primary">
                            <i class="bi bi-mortarboard-fill"></i> SMAN 4 Tasikmalaya
                        </span>
                        <span class="zl-badge zl-badge-dark">
                            <i class="bi bi-calendar-check"></i> 7 Minggu • 35 JP (2+3 JP)
                        </span>
                        <span class="zl-badge zl-badge-success">
                            <i class="bi bi-phone-fill"></i> 100% Ramah HP
                        </span>
                        <span class="zl-badge zl-badge-warning">
                            <i class="bi bi-briefcase-fill"></i> Bekal Kuliah & Kerja
                        </span>
                    </div>

                    <h1 class="display-5 fw-bold mb-3 text-dark">
                        Praktik Lintas Bidang: <span class="text-primary text-decoration-underline">UMKM & Kesiapan Pasca-SMA</span>
                    </h1>

                    <p class="lead text-secondary mb-4">
                        Modul <strong>Bab 6 Informatika Kelas XII Semester Genap</strong> yang diselaraskan dengan <strong>Kaldik Provinsi Jawa Barat TA 2026/2027</strong>. Kuasai Google Forms, Google Sheets (database & 6 rumus wajib), Literasi AI etis, Canva, hingga pembuatan <strong>CV ATS & Etika Email</strong> langsung dari HP Anda.
                    </p>

                    <!-- Guru Pengampu Card -->
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border border-2 border-dark mb-4" style="max-width: 500px;">
                        <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-person-workspace fs-4"></i>
                        </div>
                        <div>
                            <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.72rem;">Guru Pengampu Informatika</div>
                            <div class="fw-bold text-dark fs-6">{{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }}</div>
                            <div class="small text-secondary">{{ $meta['pengajar']['sekolah'] ?? 'SMA Negeri 4 Tasikmalaya' }} • {{ $meta['semester'] ?? 'Semester Genap' }}</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                        <a href="{{ route('pembelajaran.plb.minggu', 1) }}" class="zl-btn zl-btn-primary fs-6 px-4 py-3">
                            <i class="bi bi-play-circle-fill"></i> Mulai Minggu 1
                        </a>
                        <a href="{{ route('pembelajaran.plb.lkpd') }}" class="zl-btn zl-btn-outline fs-6 px-3 py-3">
                            <i class="bi bi-file-earmark-spreadsheet"></i> Buka LKPD (Tabel 6.1–6.13)
                        </a>
                        <a href="{{ route('pembelajaran.plb.cv') }}" class="zl-btn zl-btn-accent fs-6 px-3 py-3">
                            <i class="bi bi-person-vcard"></i> Studio CV ATS
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Progress Card -->
                    <div class="zl-card p-4 bg-light border-2 border-dark text-start">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-uppercase small text-muted">Progres PLB Anda</span>
                            <span id="plb-progress-text" class="fw-bold text-primary">0% Selesai</span>
                        </div>
                        <div class="progress border border-dark rounded-pill mb-3" style="height: 14px; background: #e2e8f0;">
                            <div id="plb-overall-progress" class="progress-bar bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <p id="plb-completed-count" class="small text-secondary mb-3">0 dari 7 Minggu Selesai</p>

                        <div class="border-top border-2 border-secondary pt-3 mb-3">
                            <div class="small text-muted mb-1">Status Asesmen Akhir:</div>
                            <div id="plb-home-assess-status" class="zl-badge zl-badge-primary">
                                <i class="bi bi-clock"></i> Belum Dikerjakan
                            </div>
                        </div>

                        <div class="bg-white p-2 px-3 rounded-2 border border-secondary-subtle small text-secondary mb-3">
                            <i class="bi bi-info-circle-fill text-primary"></i> <strong>Strategi Kaldik:</strong> Kerja lapangan & prototipe tuntas sebelum Ramadan (5 Feb), presentasi & CV tuntas sebelum Lebaran (5 Mar).
                        </div>

                        <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none plb-trigger-reset" style="font-size: 0.8rem;">
                            <i class="bi bi-trash"></i> Reset Progres PLB
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TIMELINE KALDIK PROV JABAR 2026/2027 -->
        <section id="kaldik-jabar" class="zl-card p-4 p-md-5 mb-5 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="zl-badge zl-badge-warning mb-2"><i class="bi bi-calendar-event"></i> Kalender Pendidikan Prov. Jawa Barat</span>
                    <h2 class="h3 fw-bold text-dark mb-1">Peta Waktu Efektif Semester Genap (Januari – Maret 2027)</h2>
                    <p class="text-secondary small mb-0">{{ $meta['referensi_kaldik'] ?? '' }} • Pola <strong>5 JP/minggu</strong> (Sesi A: 2 JP Konsep/Briefing + Sesi B: 3 JP Praktik HP di Kelas).</p>
                </div>
            </div>

            <div class="row g-3">
                @foreach($kaldik as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="plb-timeline-item h-100" data-status="{{ $item['status'] }}">
                        <span class="plb-timeline-dot"></span>
                        <div class="p-3 bg-light rounded-3 border border-2 border-dark h-100">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                                <span class="badge bg-dark text-white font-mono">{{ $item['periode'] }}</span>
                                <span class="zl-badge {{ $item['badge_class'] }}" style="font-size: 0.65rem;">{{ strtoupper($item['status']) }}</span>
                            </div>
                            <h3 class="h6 fw-bold text-dark mb-1">{{ $item['label'] }}</h3>
                            <p class="small text-secondary mb-0">{{ $item['keterangan'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- 2 PILIHAN SUB-TEMA PROYEK -->
        <section id="sub-tema" class="mb-5">
            <div class="mb-4">
                <span class="zl-badge zl-badge-success mb-2">Adaptasi Bab 6 Buku Paket</span>
                <h2 class="h3 fw-bold text-dark mb-1">Dua Pilihan Sub-Tema Proyek Kelompok</h2>
                <p class="text-secondary mb-0">Setiap kelompok (4–5 orang) memilih 1 sub-tema sesuai arah pasca-lulus, namun seluruh siswa mendapatkan bonus <strong>Paket Siap Lulus (CV ATS & Etika Email)</strong> di Minggu 7.</p>
            </div>

            <div class="row g-4">
                @foreach($subtema as $key => $st)
                <div class="col-lg-6">
                    <div class="zl-card zl-card-hover p-4 h-100 bg-white d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="badge bg-dark text-white font-mono px-3 py-2">{{ $st['kode'] }}</span>
                                <span class="zl-badge {{ $key === 'umkm' ? 'zl-badge-warning' : 'zl-badge-primary' }}">{{ $st['jalur'] }}</span>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-1">{{ $st['judul'] }}</h3>
                            <div class="small text-muted mb-3"><i class="bi bi-book-half"></i> {{ $st['adaptasi'] }}</div>
                            <p class="text-secondary small mb-3">{{ $st['deskripsi'] }}</p>

                            <div class="bg-light p-3 rounded-3 border border-2 border-secondary-subtle mb-3">
                                <div class="fw-bold small text-dark mb-2"><i class="bi bi-box-seam text-primary"></i> Keluaran Minimal (100% via HP):</div>
                                <ul class="list-unstyled mb-0 small text-secondary">
                                    @foreach($st['keluaran'] as $kel)
                                    <li class="mb-1"><i class="bi bi-check2-circle text-success me-1"></i> {{ $kel }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 border border-2 border-dark" style="background: {{ $key === 'umkm' ? '#fef3c7' : '#dbeafe' }};">
                            <div class="small fw-bold text-dark"><i class="bi bi-stars"></i> Bekal Masa Depan:</div>
                            <div class="small text-dark">{{ $st['bekal'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- 5 PERAN TIM (TABEL 6.3) -->
        <section class="zl-card p-4 p-md-5 mb-5 bg-white">
            <div class="mb-4">
                <span class="zl-badge zl-badge-primary mb-2">Tabel 6.3 Buku Paket</span>
                <h2 class="h4 fw-bold text-dark mb-1">Pembagian 5 Peran Kerja Profesional dalam Tim</h2>
                <p class="text-secondary small mb-0">Setiap siswa memegang peran spesifik yang nanti langsung dicantumkan sebagai <strong>Pengalaman Proyek Nyata</strong> di CV ATS mereka.</p>
            </div>
            <div class="row g-3">
                @foreach($peranTim as $peran)
                <div class="col-md-6 col-lg-4">
                    <div class="p-3 bg-light rounded-3 border border-2 border-dark h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-dark text-white font-mono">PERAN #{{ $peran['no'] }}</span>
                            <span class="small fw-bold text-primary">{{ $peran['industri'] }}</span>
                        </div>
                        <h3 class="h6 fw-bold text-dark mb-2">{{ $peran['buku'] }}</h3>
                        <ul class="mb-0 ps-3 small text-secondary">
                            @foreach($peran['tugas'] as $t)
                            <li class="mb-1">{{ $t }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- DAFTAR 7 MINGGU PEMBELAJARAN (35 JP) -->
        <section id="daftar-minggu" class="mb-5">
            <div class="mb-4">
                <span class="zl-badge zl-badge-dark mb-2">Kurikulum 7 Minggu • 35 JP</span>
                <h2 class="h3 fw-bold text-dark mb-1">Daftar Materi & Studio Praktik Mingguan</h2>
                <p class="text-secondary mb-0">Setiap minggu terdiri dari <strong>Sesi A (2 JP)</strong> dan <strong>Sesi B (3 JP Praktik HP)</strong>, dilengkapi tips layar HP, contoh dua sub-tema, rumus/prompt siap salin, checklist, dan kuis pemahaman.</p>
            </div>

            <div class="row g-4">
                @foreach($mingguList as $item)
                <div class="col-md-6">
                    <div class="zl-card zl-card-hover p-4 h-100 d-flex flex-column justify-content-between bg-white">
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-dark text-white font-mono px-3 py-2 rounded-pill">MINGGU {{ $item['nomor'] }}</span>
                                    <span class="zl-badge {{ $item['fase_badge'] }}">{{ $item['fase'] }}</span>
                                </div>
                                <span id="plb-week-status-{{ $item['id'] }}" class="zl-badge zl-badge-primary">
                                    <i class="bi bi-book"></i> Siap Dipelajari
                                </span>
                            </div>

                            <div class="small text-muted fw-semibold mb-1">
                                <i class="bi bi-calendar3 text-primary"></i> {{ $item['tanggal'] }} • <i class="bi bi-stopwatch text-warning"></i> {{ $item['durasi'] }}
                            </div>

                            <h3 class="h5 fw-bold text-dark mb-2">{{ $item['judul'] }}</h3>
                            <p class="text-secondary small mb-3">{{ $item['ringkasan'] }}</p>

                            <div class="bg-light p-3 rounded-3 border border-1 border-secondary-subtle mb-3 small">
                                <div class="fw-bold text-dark mb-1"><i class="bi bi-layers text-primary"></i> Alur 2+3 JP:</div>
                                <div class="text-secondary mb-1"><strong>2 JP:</strong> {{ $item['sesi']['a']['label'] }}</div>
                                <div class="text-secondary"><strong>3 JP:</strong> {{ $item['sesi']['b']['label'] }}</div>
                            </div>
                        </div>

                        <div class="pt-3 border-top border-light-subtle d-flex justify-content-between align-items-center">
                            <span class="small text-muted">
                                <i class="bi bi-check2-square"></i> Checklist + 3 Kuis
                                @if(!empty($item['has_sheets_simulator']))
                                    <span class="badge text-bg-success ms-1">Simulator Sheets</span>
                                @endif
                            </span>
                            <a href="{{ route('pembelajaran.plb.minggu', $item['id']) }}" id="plb-week-btn-{{ $item['id'] }}" class="zl-btn zl-btn-primary btn-sm">
                                Buka Materi <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- HUB PERANGKAT PRAKTIK & ASESMEN AKHIR -->
        <section class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="zl-card p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="zl-badge zl-badge-primary mb-2">Tabel 6.1 – 6.13</span>
                        <h3 class="h5 fw-bold text-dark mb-2">LKPD Digital Bab 6</h3>
                        <p class="small text-secondary mb-3">Isi Catatan Arahan, Anggota & Peran, Rencana Kerja, Jurnal Kelompok, Asesmen Teman, dan Refleksi Elemen langsung di HP lalu ekspor ke PDF.</p>
                    </div>
                    <a href="{{ route('pembelajaran.plb.lkpd') }}" class="zl-btn zl-btn-outline btn-sm w-100">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Buka LKPD Digital
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="zl-card p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="zl-badge zl-badge-success mb-2">Minggu 7 / Ujian Praktik</span>
                        <h3 class="h5 fw-bold text-dark mb-2">Studio CV ATS & Email</h3>
                        <p class="small text-secondary mb-3">Susun CV ATS 1 halaman (otomatis memasukkan proyek Bab 6), simpan PDF rapi, dan praktik kirim email lamaran/beasiswa profesional.</p>
                    </div>
                    <a href="{{ route('pembelajaran.plb.cv') }}" class="zl-btn zl-btn-primary btn-sm w-100">
                        <i class="bi bi-person-vcard"></i> Buka Studio CV ATS
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="zl-card p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="zl-badge zl-badge-warning mb-2">KKTP: {{ $asesmenMeta['kktp_threshold'] }} / 100</span>
                        <h3 class="h5 fw-bold text-dark mb-2">Asesmen Akhir ({{ $asesmenMeta['total_soal'] }} Soal)</h3>
                        <p class="small text-secondary mb-3">Uji penguasaan Google Sheets, Literasi AI, Manajemen Proyek, CV ATS, dan Keamanan Digital dengan skor otomatis & cetak hasil PDF.</p>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('pembelajaran.plb.asesmen') }}" class="zl-btn zl-btn-accent btn-sm w-100">
                            <i class="bi bi-pencil-square"></i> Mulai Asesmen Akhir
                        </a>
                        <a href="{{ route('pembelajaran.plb.hasil') }}" class="small text-center text-dark fw-semibold text-decoration-underline">
                            Lihat Hasil & Pembahasan
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
