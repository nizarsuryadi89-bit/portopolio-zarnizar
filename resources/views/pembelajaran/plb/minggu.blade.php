@extends('pembelajaran.plb.layout')

@section('title', 'Minggu ' . $minggu['nomor'] . ': ' . $minggu['judul'] . ' — Zarnizar Learning PLB')
@section('meta_description', $minggu['ringkasan'])

@section('content')
<div class="py-4 py-lg-5 plb-week-page" data-week-id="{{ $id }}">
    <div class="container">

        <!-- Breadcrumb & Top Navigation -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 zl-no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembelajaran.plb.index') }}" class="text-decoration-none">Beranda PLB</a></li>
                    <li class="breadcrumb-item active fw-bold" aria-current="page">Minggu {{ $minggu['nomor'] }}</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($prevId)
                    <a href="{{ route('pembelajaran.plb.minggu', $prevId) }}" class="btn btn-sm btn-outline-dark border-2">
                        <i class="bi bi-chevron-left"></i> Minggu {{ $prevId }}
                    </a>
                @endif

                <button type="button" class="btn btn-sm zl-btn-outline plb-btn-complete-week" data-week-id="{{ $id }}">
                    <i class="bi bi-check2-circle"></i> Tandai Selesai
                </button>

                @if($nextId)
                    <a href="{{ route('pembelajaran.plb.minggu', $nextId) }}" class="btn btn-sm btn-primary border-2 border-dark text-white shadow-sm">
                        Minggu {{ $nextId }} <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <a href="{{ route('pembelajaran.plb.cv') }}" class="btn btn-sm btn-warning border-2 border-dark text-dark fw-bold shadow-sm">
                        Studio CV ATS <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Header Card -->
        <div class="zl-card p-4 p-md-5 mb-5 bg-white">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="zl-badge zl-badge-dark">Minggu {{ $minggu['nomor'] }} / 0{{ $totalMinggu }}</span>
                <span class="zl-badge {{ $minggu['fase_badge'] }}">{{ $minggu['fase'] }}</span>
                <span class="zl-badge zl-badge-warning"><i class="bi bi-calendar3"></i> {{ $minggu['tanggal'] }}</span>
                <span class="zl-badge zl-badge-primary"><i class="bi bi-stopwatch"></i> {{ $minggu['durasi'] }}</span>
            </div>

            <h1 class="h2 fw-bold text-dark mb-2">{{ $minggu['judul'] }}</h1>
            <p class="small text-muted mb-3"><i class="bi bi-book"></i> <strong>Keterkaitan Buku Paket:</strong> {{ $minggu['keterkaitan_buku'] }}</p>
            <p class="lead text-secondary mb-4">{{ $minggu['ringkasan'] }}</p>

            <!-- Target Kemampuan -->
            <div class="p-3 bg-light rounded-3 border border-2 border-secondary-subtle">
                <div class="fw-bold text-dark mb-2"><i class="bi bi-bullseye text-primary"></i> Target Kemampuan (Tujuan Pembelajaran):</div>
                <div class="row g-2">
                    @foreach($minggu['tujuan'] as $tujuan)
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2 small text-secondary">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span>{{ $tujuan }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bagian 1: Pembagian Sesi A (2 JP) & Sesi B (3 JP) -->
        <section class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="zl-badge zl-badge-primary">Bagian 1</span>
                <h2 class="h4 fw-bold text-dark mb-0">Alur Kegiatan Kelas (Pola 2 JP + 3 JP)</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="plb-session-card">
                        <div class="plb-session-header-a">
                            <i class="bi bi-easel2-fill me-1"></i> {{ $minggu['sesi']['a']['label'] }}
                        </div>
                        <div class="p-4">
                            <ol class="mb-0 ps-3 small text-secondary">
                                @foreach($minggu['sesi']['a']['langkah'] as $step)
                                <li class="mb-2">{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="plb-session-card">
                        <div class="plb-session-header-b">
                            <i class="bi bi-phone-fill me-1"></i> {{ $minggu['sesi']['b']['label'] }}
                        </div>
                        <div class="p-4">
                            <ol class="mb-0 ps-3 small text-secondary">
                                @foreach($minggu['sesi']['b']['langkah'] as $step)
                                <li class="mb-2">{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian 2: Konsep Inti & Tips Praktik HP -->
        <section class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="zl-badge zl-badge-primary">Bagian 2</span>
                <h2 class="h4 fw-bold text-dark mb-0">Konsep Inti & Panduan Layar HP</h2>
            </div>

            <div class="row g-4 mb-4">
                @foreach($minggu['konsep'] as $konsep)
                <div class="col-lg-6">
                    <div class="zl-card p-4 h-100 bg-white">
                        <h3 class="h5 fw-bold text-primary mb-2">{{ $konsep['judul'] }}</h3>
                        <p class="text-secondary small mb-3">{{ $konsep['deskripsi'] }}</p>
                        @if(!empty($konsep['poin']))
                        <div class="bg-light p-3 rounded-2 border border-1 border-secondary-subtle">
                            <ul class="mb-0 ps-3 small text-secondary">
                                @foreach($konsep['poin'] as $pt)
                                <li class="mb-1">{{ $pt }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Tips Praktik HP -->
            @if(!empty($minggu['tips_hp']))
            <div class="plb-hp-tip p-4">
                <div class="fw-bold text-dark mb-2"><i class="bi bi-lightbulb-fill text-warning"></i> Tips Praktik Cepat Menggunakan HP:</div>
                <ul class="mb-0 ps-3 small text-dark">
                    @foreach($minggu['tips_hp'] as $tip)
                    <li class="mb-1">{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </section>

        <!-- Bagian 3: Panduan Spesifik Sub-Tema (UMKM vs Riset Kuliah/Kerja) -->
        @if(!empty($minggu['jalur']))
        <section class="mb-5 plb-tab-switcher">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="zl-badge zl-badge-success">Bagian 3</span>
                    <h2 class="h4 fw-bold text-dark mb-0">Panduan Sesuai Sub-Tema Kelompok</h2>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="plb-tab-btn btn-sm active" data-tab-target="umkm">
                        <i class="bi bi-shop"></i> Sub-Tema A: UMKM
                    </button>
                    <button type="button" class="plb-tab-btn btn-sm" data-tab-target="karier">
                        <i class="bi bi-mortarboard"></i> Sub-Tema B: Riset Kuliah/Kerja
                    </button>
                </div>
            </div>

            <div class="zl-card p-4 bg-white">
                <div class="plb-tab-panel" data-tab-panel="umkm" style="display: block;">
                    <h3 class="h5 fw-bold text-dark mb-2"><i class="bi bi-shop text-warning me-1"></i> {{ $minggu['jalur']['umkm']['judul'] }}</h3>
                    <p class="text-secondary mb-0">{{ $minggu['jalur']['umkm']['isi'] }}</p>
                </div>
                <div class="plb-tab-panel" data-tab-panel="karier" style="display: none;">
                    <h3 class="h5 fw-bold text-dark mb-2"><i class="bi bi-mortarboard text-primary me-1"></i> {{ $minggu['jalur']['karier']['judul'] }}</h3>
                    <p class="text-secondary mb-0">{{ $minggu['jalur']['karier']['isi'] }}</p>
                </div>
            </div>
        </section>
        @endif

        <!-- INTERACTIVE GOOGLE SHEETS FORMULA SIMULATOR (KHUSUS MINGGU 2 & 4) -->
        @if(!empty($minggu['has_sheets_simulator']))
        <section id="plb-sheets-simulator" class="mb-5 plb-tab-switcher">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="zl-badge zl-badge-warning"><i class="bi bi-table"></i> Simulator Live</span>
                    <h2 class="h4 fw-bold text-dark mb-0">Simulator Rumus Google Sheets Interaktif</h2>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="plb-tab-btn btn-sm active" data-tab-target="sim-umkm">
                        Mode UMKM (VLOOKUP & SUMIF)
                    </button>
                    <button type="button" class="plb-tab-btn btn-sm" data-tab-target="sim-karier">
                        Mode Riset (COUNTIF & IF)
                    </button>
                </div>
            </div>

            <div class="zl-card p-4 bg-white">
                <!-- Mode UMKM -->
                <div class="plb-tab-panel" data-tab-panel="sim-umkm" style="display: block;">
                    <p class="small text-secondary mb-3">Coba ubah <strong>Nama Menu</strong> atau <strong>Qty</strong> pada tabel di bawah ini langsung dari HP. Perhatikan bagaimana <code>VLOOKUP</code>, <code>SUM</code>, <code>SUMIF</code>, dan <code>IF</code> menghitung ulang secara otomatis!</p>
                    <div class="plb-formula-bar mb-3">
                        fx: =IFERROR(VLOOKUP(B2; Master!$A$2:$C$5; 3; FALSE); 0) &nbsp;|&nbsp; =SUMIF(B2:B5; "Kopi Susu"; E2:E5)
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="plb-sheet-grid">
                            <thead>
                                <tr>
                                    <th>Baris</th>
                                    <th>B: Nama Menu (Dropdown)</th>
                                    <th>C: Qty</th>
                                    <th>D: Harga (VLOOKUP)</th>
                                    <th>E: Omzet (=C*D)</th>
                                    <th>F: Laba Bersih</th>
                                </tr>
                            </thead>
                            <tbody id="plb-sim-umkm-body"></tbody>
                        </table>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">Total Omzet (SUM)</div>
                                <div class="fw-bold text-dark font-mono" id="plb-sim-total-omzet">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">Total Laba (SUM)</div>
                                <div class="fw-bold text-success font-mono" id="plb-sim-total-laba">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">SUMIF "Kopi Susu"</div>
                                <div class="fw-bold text-primary font-mono" id="plb-sim-sumif-kopi">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">IF Target &ge; 150rb</div>
                                <div class="mt-1"><span id="plb-sim-if-target" class="zl-badge zl-badge-success">-</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mode Riset Kuliah/Kerja -->
                <div class="plb-tab-panel" data-tab-panel="sim-karier" style="display: none;">
                    <p class="small text-secondary mb-3">Coba ubah <strong>Pilihan Jalur</strong> atau <strong>Skor Kesiapan (1–5)</strong> responden. Lihat bagaimana <code>COUNTIF</code>, <code>AVERAGE</code>, dan <code>IF</code> memperbarui ringkasan survei!</p>
                    <div class="plb-formula-bar mb-3">
                        fx: =COUNTIF(C2:C6; "Kuliah") &nbsp;|&nbsp; =IF(D2>=4; "Siap"; IF(D2>=3; "Cukup"; "Perlu Bimbingan"))
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="plb-sheet-grid">
                            <thead>
                                <tr>
                                    <th>Baris</th>
                                    <th>B: Responden</th>
                                    <th>C: Jalur Pasca-SMA</th>
                                    <th>D: Skor Kesiapan (1–5)</th>
                                    <th>E: Status (Nested IF)</th>
                                </tr>
                            </thead>
                            <tbody id="plb-sim-karier-body"></tbody>
                        </table>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">COUNTIF "Kuliah"</div>
                                <div class="fw-bold text-primary font-mono" id="plb-sim-count-kuliah">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">COUNTIF "Kerja"</div>
                                <div class="fw-bold text-dark font-mono" id="plb-sim-count-kerja">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 px-3 bg-light border border-2 border-dark rounded-3">
                                <div class="small text-muted">Rata-rata Skor (AVERAGE)</div>
                                <div class="fw-bold text-success font-mono" id="plb-sim-avg-skor">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        <!-- Bagian 4: Rumus / Prompt / Template Siap Salin -->
        @if(!empty($minggu['copy_blocks']))
        <section class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="zl-badge zl-badge-dark">Template Siap Salin</span>
                <h2 class="h4 fw-bold text-dark mb-0">Salin Rumus, Prompt AI & Format Praktis</h2>
            </div>
            @foreach($minggu['copy_blocks'] as $cIdx => $blk)
            <div class="zl-code-block mb-3">
                <div class="zl-code-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="zl-code-dots">
                            <span class="zl-code-dot zl-dot-red"></span>
                            <span class="zl-code-dot zl-dot-yellow"></span>
                            <span class="zl-code-dot zl-dot-green"></span>
                        </div>
                        <span class="text-light small fw-semibold">{{ $blk['label'] }}</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 plb-copy-btn" data-copy-target="plb-copy-{{ $id }}-{{ $cIdx }}" data-copy-style="btn-outline-light">
                        <i class="bi bi-clipboard"></i> Salin
                    </button>
                </div>
                <pre class="plb-copy-pre" id="plb-copy-{{ $id }}-{{ $cIdx }}">{{ $blk['isi'] }}</pre>
            </div>
            @endforeach
        </section>
        @endif

        <!-- Bagian 5: Checklist Progres Mingguan -->
        <section class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="zl-badge zl-badge-success">Checklist Minggu {{ $minggu['nomor'] }}</span>
                    <h2 class="h4 fw-bold text-dark mb-0">Target Selesai Minggu Ini</h2>
                </div>
                <a href="{{ route('pembelajaran.plb.lkpd') }}" class="btn btn-sm btn-outline-dark border-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Catat di LKPD Digital
                </a>
            </div>
            <div class="zl-card p-4 bg-white">
                <div class="d-grid gap-2">
                    @foreach($minggu['checklist'] as $ckIdx => $ckText)
                    <label class="plb-check-item">
                        <input type="checkbox" class="plb-week-checkbox" data-check-idx="{{ $ckIdx }}">
                        <span class="small">{{ $ckText }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Bagian 6: Kuis Pemahaman Mandiri (3 Soal) -->
        <section class="mb-5">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="zl-badge zl-badge-warning">Evaluasi Singkat</span>
                <h2 class="h4 fw-bold text-dark mb-0">Kuis Pemahaman Minggu {{ $minggu['nomor'] }} ({{ count($minggu['kuis']) }} Soal)</h2>
            </div>

            <form id="plb-week-quiz-form">
                @foreach($minggu['kuis'] as $qIdx => $q)
                <div class="zl-quiz-card plb-quiz-item" data-answer="{{ $q['jawaban'] }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark text-white font-mono">KUIS {{ $qIdx + 1 }}</span>
                    </div>
                    <p class="fw-bold text-dark mb-3">{{ $q['pertanyaan'] }}</p>

                    <div class="zl-options-group">
                        @foreach($q['pilihan'] as $optIdx => $optText)
                        <label class="zl-option-label">
                            <input type="radio" name="{{ $q['id'] }}" value="{{ $optIdx }}">
                            <span class="small">{{ $optText }}</span>
                        </label>
                        @endforeach
                    </div>

                    <div class="zl-explanation-box" style="display: none;">
                        <strong>Pembahasan:</strong> {{ $q['pembahasan'] }}
                    </div>
                </div>
                @endforeach

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <button type="button" id="plb-week-quiz-submit" class="zl-btn zl-btn-primary">
                        <i class="bi bi-check-all"></i> Periksa Jawaban Kuis
                    </button>
                    <button type="button" class="zl-btn zl-btn-outline plb-btn-complete-week" data-week-id="{{ $id }}">
                        <i class="bi bi-check2-circle"></i> Tandai Selesai
                    </button>
                </div>

                <div id="plb-week-quiz-summary" style="display: none;"></div>
            </form>
        </section>

        <!-- Refleksi & Langkah Berikutnya -->
        <section class="zl-card p-4 bg-white border-2 border-dark">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="zl-badge zl-badge-primary mb-2">Catatan Guru</span>
                    <p class="fst-italic text-dark mb-0">"{{ $minggu['refleksi'] }}"</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="small text-muted mb-2 fw-bold text-uppercase">Langkah Berikutnya</div>
                    @if($nextId)
                        <a href="{{ route('pembelajaran.plb.minggu', $nextId) }}" class="zl-btn zl-btn-primary w-100 w-lg-auto">
                            Lanjut ke Minggu {{ $nextId }} <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <div class="d-grid gap-2">
                            <a href="{{ route('pembelajaran.plb.cv') }}" class="zl-btn zl-btn-primary">
                                <i class="bi bi-person-vcard"></i> Buat CV ATS & Email
                            </a>
                            <a href="{{ route('pembelajaran.plb.asesmen') }}" class="zl-btn zl-btn-accent">
                                <i class="bi bi-pencil-square"></i> Kerjakan Asesmen Akhir
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
