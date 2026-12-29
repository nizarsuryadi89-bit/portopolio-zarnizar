@extends('pembelajaran.plb.layout')

@section('title', 'Hasil Asesmen Akhir Bab 6 PLB — Zarnizar Learning')
@section('meta_description', 'Lembar hasil asesmen akhir Bab 6 Praktik Lintas Bidang Informatika Kelas XII SMA Negeri 4 Tasikmalaya lengkap dengan pembahasan dan fitur cetak PDF.')

@section('content')
<div class="py-4 py-lg-5 plb-result-page">
    <div class="container">

        <!-- Breadcrumb & Actions -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 zl-no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembelajaran.plb.index') }}" class="text-decoration-none">Beranda PLB</a></li>
                    <li class="breadcrumb-item active fw-bold" aria-current="page">Hasil Asesmen</li>
                </ol>
            </nav>

            <div class="d-flex align-items-center gap-2">
                <button type="button" id="plb-print-result-btn" class="zl-btn zl-btn-outline btn-sm">
                    <i class="bi bi-printer-fill"></i> Cetak Hasil / Simpan PDF
                </button>
                <a href="{{ route('pembelajaran.plb.asesmen') }}" class="zl-btn zl-btn-accent btn-sm">
                    <i class="bi bi-arrow-repeat"></i> Ulangi Asesmen
                </a>
            </div>
        </div>

        <!-- Empty State -->
        <div id="plb-result-empty" class="zl-card p-5 bg-white text-center my-4" style="display: none;">
            <div class="mb-3"><i class="bi bi-clipboard-x text-muted" style="font-size: 3.5rem;"></i></div>
            <h2 class="h4 fw-bold text-dark mb-2">Belum Ada Hasil Asesmen PLB</h2>
            <p class="text-secondary mb-4 mx-auto" style="max-width: 500px;">
                Anda belum menyelesaikan Asesmen Akhir Bab 6 PLB pada perangkat ini. Silakan kerjakan 10 soal terlebih dahulu untuk melihat nilai dan pembahasannya.
            </p>
            <a href="{{ route('pembelajaran.plb.asesmen') }}" class="zl-btn zl-btn-primary px-4 py-2">
                <i class="bi bi-pencil-square"></i> Buka Halaman Asesmen
            </a>
        </div>

        <!-- Result Content -->
        <div id="plb-result-content">
            <!-- Print Header -->
            <div class="zl-print-header d-none">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <h1 class="h4 fw-bold mb-0">LAPORAN HASIL ASESMEN AKHIR INFORMATIKA</h1>
                        <div class="text-uppercase small">Bab 6: Praktik Lintas Bidang — UMKM & Kesiapan Pasca-SMA (Semester Genap)</div>
                        <div class="small text-muted">SMA Negeri 4 Tasikmalaya • Pengajar: {{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }}</div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">Zarnizar Learning</div>
                        <div class="small text-muted">zarnizar.com/pembelajaran/plb</div>
                    </div>
                </div>
            </div>

            <!-- Score Card -->
            <div class="zl-card p-4 p-md-5 bg-white mb-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="zl-badge zl-badge-primary">Hasil Evaluasi Siswa</span>
                            <span class="zl-badge zl-badge-dark">Standar KKTP: {{ $asesmen['kktp_threshold'] ?? 75 }}</span>
                        </div>

                        <h1 class="h3 fw-bold text-dark mb-3">Hasil Asesmen Bab 6 Praktik Lintas Bidang</h1>

                        <div class="row g-2 mb-4">
                            <div class="col-sm-6">
                                <div class="p-2 px-3 bg-light rounded-2 border">
                                    <div class="small text-muted">Nama Siswa:</div>
                                    <div class="fw-bold text-dark fs-6" id="plb-res-name">-</div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="p-2 px-3 bg-light rounded-2 border">
                                    <div class="small text-muted">Kelas:</div>
                                    <div class="fw-bold text-dark fs-6" id="plb-res-class">-</div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="p-2 px-3 bg-light rounded-2 border">
                                    <div class="small text-muted">Waktu Selesai:</div>
                                    <div class="fw-bold text-dark" id="plb-res-date" style="font-size: 0.85rem;">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-light border border-2 border-dark mb-0">
                            <div id="plb-res-motivation" class="text-secondary small">Memuat catatan guru...</div>
                        </div>
                    </div>

                    <div class="col-lg-4 text-center">
                        <div class="zl-card p-4 bg-light border-2 border-dark">
                            <div class="small fw-bold text-uppercase text-muted mb-1">Nilai Akhir Siswa</div>
                            <div class="display-3 fw-bold text-primary font-mono lh-1 mb-2">
                                <span id="plb-res-score">0</span><span class="fs-4 text-muted">/100</span>
                            </div>
                            <div class="mb-3">
                                <span id="plb-res-kktp-badge" class="zl-badge zl-badge-success fs-6 py-2 px-3">Memeriksa...</span>
                            </div>
                            <div class="d-flex justify-content-center gap-3 small border-top pt-2">
                                <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> <span id="plb-res-correct">0 Benar</span></span>
                                <span class="text-muted">|</span>
                                <span class="text-danger fw-bold"><i class="bi bi-x-circle-fill"></i> <span id="plb-res-wrong">0 Salah</span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Breakdown -->
            <h2 class="h4 fw-bold text-dark mb-3"><i class="bi bi-list-check text-primary"></i> Rincian Jawaban & Pembahasan Soal</h2>

            @php $letters = ['A', 'B', 'C', 'D']; @endphp
            @foreach($soal as $idx => $item)
                @php
                    $qNum = $item['id'] ?? ($idx + 1);
                    $kunci = $letters[$item['jawaban']] ?? 'A';
                @endphp
                <div class="zl-card p-4 bg-white mb-3 plb-breakdown-card" data-q="{{ $qNum }}" data-kunci="{{ $kunci }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-dark text-white font-mono">SOAL #{{ $qNum }}</span>
                            <span class="badge text-bg-light border small">{{ $item['topik'] }}</span>
                        </div>
                        <span class="plb-bd-status zl-badge zl-badge-primary">-</span>
                    </div>
                    <p class="fw-bold text-dark small mb-2">{{ $item['pertanyaan'] }}</p>
                    <div class="d-flex flex-wrap gap-3 small mb-2">
                        <span>Jawaban Anda: <strong class="font-mono plb-bd-user">-</strong></span>
                        <span>Kunci Jawaban: <strong class="font-mono text-success">{{ $kunci }}</strong></span>
                    </div>
                    <div class="p-2 px-3 bg-light rounded-2 border small text-secondary">
                        <strong>Pembahasan:</strong> {{ $item['pembahasan'] }}
                    </div>
                </div>
            @endforeach

            <div class="d-flex flex-wrap justify-content-between gap-2 mt-4 zl-no-print">
                <a href="{{ route('pembelajaran.plb.index') }}" class="zl-btn zl-btn-outline">
                    <i class="bi bi-house-door"></i> Kembali ke Beranda PLB
                </a>
                <a href="{{ route('pembelajaran.plb.asesmen') }}" class="zl-btn zl-btn-primary">
                    <i class="bi bi-arrow-repeat"></i> Ulangi Asesmen
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
