@extends('pembelajaran.plb.layout')

@section('title', 'Asesmen Akhir Bab 6 PLB — Zarnizar Learning')
@section('meta_description', 'Asesmen Akhir Informatika Kelas XII Semester Genap: 10 soal studi kasus Praktik Lintas Bidang, Google Sheets, Literasi AI, CV ATS, dan Etika Digital (KKTP 75).')

@section('content')
<div class="py-4 py-lg-5">
    <div class="container">

        <!-- Breadcrumb & Back -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembelajaran.plb.index') }}" class="text-decoration-none">Beranda PLB</a></li>
                    <li class="breadcrumb-item active fw-bold" aria-current="page">Asesmen Akhir</li>
                </ol>
            </nav>

            <a href="{{ route('pembelajaran.plb.index') }}" class="btn btn-sm btn-outline-dark border-2">
                <i class="bi bi-x-circle"></i> Batal & Kembali
            </a>
        </div>

        <div class="row g-4">
            <!-- Left: Questions -->
            <div class="col-lg-8">
                <div class="zl-card p-4 bg-white mb-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="zl-badge zl-badge-warning">Evaluasi Akhir PLB</span>
                        <span class="zl-badge zl-badge-dark">10 Soal • Bobot @10 Poin</span>
                        <span class="zl-badge zl-badge-success">KKTP: {{ $asesmen['kktp_threshold'] ?? 75 }} Poin</span>
                    </div>

                    <h1 class="h3 fw-bold text-dark mb-2">{{ $asesmen['judul'] ?? 'Asesmen Akhir Bab 6 PLB' }}</h1>
                    <p class="text-secondary small mb-3">{{ $asesmen['instruksi'] ?? '' }}</p>

                    <!-- Student Identity -->
                    <div class="p-3 bg-light rounded-3 border border-2 border-dark">
                        <div class="fw-bold small text-dark mb-2"><i class="bi bi-person-badge"></i> Identitas Siswa (Tampil di Lembar Hasil PDF):</div>
                        <div class="row g-2">
                            <div class="col-md-7">
                                <label for="plb-student-name" class="form-label small text-muted mb-1">Nama Lengkap Siswa:</label>
                                <input type="text" id="plb-student-name" class="form-control form-control-sm border-2 border-dark" placeholder="Contoh: Ahmad Fauzan">
                            </div>
                            <div class="col-md-5">
                                <label for="plb-student-class" class="form-label small text-muted mb-1">Kelas:</label>
                                <input type="text" id="plb-student-class" class="form-control form-control-sm border-2 border-dark" placeholder="Contoh: XII-3">
                            </div>
                        </div>
                    </div>
                </div>

                <form id="plb-assessment-form" data-result-url="{{ route('pembelajaran.plb.hasil') }}">
                    @php $letters = ['A', 'B', 'C', 'D']; @endphp

                    @foreach($soal as $index => $item)
                        @php
                            $qNum = $item['id'] ?? ($index + 1);
                            $correctLetter = $letters[$item['jawaban']] ?? 'A';
                        @endphp
                        <div class="zl-card p-4 bg-white mb-4" id="plb-soal-{{ $qNum }}" data-kunci="{{ $correctLetter }}" data-q="{{ $qNum }}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge bg-dark text-white font-mono px-3 py-2">SOAL #{{ $qNum }}</span>
                                    <span class="zl-badge {{ $item['tingkat'] === 'Mudah' ? 'zl-badge-success' : ($item['tingkat'] === 'Sedang' ? 'zl-badge-warning' : 'zl-badge-danger') }}">
                                        {{ $item['tingkat'] }}
                                    </span>
                                    <span class="badge text-bg-light border text-muted small d-none d-sm-inline">{{ $item['topik'] }}</span>
                                </div>
                                <span class="badge text-bg-secondary font-mono">10 Poin</span>
                            </div>

                            <p class="fw-bold text-dark mb-3">{{ $item['pertanyaan'] }}</p>

                            @if(!empty($item['konteks']))
                            <div class="zl-code-block mb-3">
                                <div class="zl-code-header">
                                    <span class="text-secondary small font-mono">data_kasus_{{ $qNum }}.txt</span>
                                </div>
                                <pre class="plb-copy-pre py-2">{{ $item['konteks'] }}</pre>
                            </div>
                            @endif

                            <div class="zl-options-group">
                                @foreach($item['pilihan'] as $optIdx => $optTxt)
                                    @php $currLetter = $letters[$optIdx] ?? 'A'; @endphp
                                    <label class="zl-option-label">
                                        <input type="radio" name="q{{ $qNum }}" value="{{ $currLetter }}">
                                        <span class="small">{{ $optTxt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="zl-card p-4 bg-white text-center">
                        <p class="small text-secondary mb-3">Pastikan seluruh 10 soal sudah terjawab sebelum menekan tombol kirim.</p>
                        <button type="button" id="plb-assessment-submit" class="zl-btn zl-btn-primary px-5 py-3 fs-6">
                            <i class="bi bi-send-check-fill"></i> Kirim Jawaban & Lihat Nilai
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Sticky Navigation Palette -->
            <div class="col-lg-4 zl-palette-container">
                <div class="zl-card p-4 bg-white sticky-top" style="top: 90px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-grid-3x3-gap"></i> Navigasi Soal</h2>
                        <span id="plb-assess-answered" class="zl-badge zl-badge-primary">0 / 10 Dijawab</span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @for($i = 1; $i <= 10; $i++)
                            <button type="button" id="plb-pal-{{ $i }}" class="zl-palette-btn plb-palette-jump" data-q="{{ $i }}">
                                {{ $i }}
                            </button>
                        @endfor
                    </div>

                    <div class="small text-muted border-top pt-3">
                        <div class="mb-1"><span class="badge bg-primary me-1">&nbsp;</span> Sudah dijawab</div>
                        <div><span class="badge bg-white border border-dark text-dark me-1">&nbsp;</span> Belum dijawab</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
