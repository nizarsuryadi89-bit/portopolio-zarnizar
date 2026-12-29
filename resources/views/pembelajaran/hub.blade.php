<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zarnizar Learning — Portal Pembelajaran Informatika Kelas XII</title>
    <meta name="description" content="Portal Menu Pembelajaran Informatika Kelas XII SMA Negeri 4 Tasikmalaya oleh Nizar Suryadi, S.T. Pilih modul: Bab 6 Praktik Lintas Bidang (UMKM & Kesiapan Pasca-SMA) atau Belajar Membaca Kode Python.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Zarnizar">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Zarnizar Learning — Portal Pembelajaran Informatika Kelas XII">
    <meta property="og:description" content="Pilih materi pembelajaran Informatika Kelas XII SMA Negeri 4 Tasikmalaya: Bab 6 PLB (Semester Genap) dan Membaca Kode Python.">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts: Space Grotesk & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons & Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/pembelajaran.css', 'resources/css/pembelajaran-plb.css'])
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/pembelajaran.css') }}">
    @endif

    <style>
        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        code, pre, .font-mono {
            font-family: 'JetBrains Mono', monospace !important;
        }
    </style>
</head>
<body class="zl-app">

    <!-- Top Notice Banner -->
    <div class="bg-dark text-white py-2 px-3 border-bottom border-black">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-mortarboard-fill text-warning"></i>
                <span><strong>Portal Pembelajaran Informatika Kelas XII:</strong> Pilih modul materi di bawah sesuai kelas & semester Anda.</span>
            </div>
            <div class="small text-secondary d-none d-md-block">
                Progres belajar tersimpan otomatis di perangkat Anda
            </div>
        </div>
    </div>

    <!-- Header Navbar -->
    <header class="zl-navbar">
        <div class="container py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <a href="{{ route('pembelajaran.index') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                    <div class="bg-primary text-white p-2 rounded-3 border border-2 border-dark shadow-sm">
                        <i class="bi bi-grid-1x2-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 lh-1 text-dark">Zarnizar Learning</div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 0.04em;">PORTAL PEMBELAJARAN • SMAN 4 TASIKMALAYA</div>
                    </div>
                </a>

                <nav class="d-flex align-items-center flex-wrap gap-2">
                    <a href="{{ route('pembelajaran.plb.index') }}" class="btn btn-sm btn-success text-white border-2 border-dark fw-semibold shadow-sm">
                        <i class="bi bi-kanban"></i> Bab 6 PLB (Genap)
                    </a>
                    <a href="{{ route('pembelajaran.python.index') }}" class="btn btn-sm btn-outline-primary border-2 fw-semibold">
                        <i class="bi bi-terminal"></i> Kode Python
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-light border border-2 border-dark text-secondary fw-semibold">
                        <i class="bi bi-arrow-left"></i> zarnizar.com
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 py-4 py-lg-5 zl-portal-hub">
        <div class="container">

            <!-- HERO PORTAL -->
            <div class="zl-card p-4 p-md-5 mb-5 bg-white">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="zl-badge zl-badge-primary">
                                <i class="bi bi-mortarboard-fill"></i> SMA Negeri 4 Tasikmalaya
                            </span>
                            <span class="zl-badge zl-badge-dark">
                                <i class="bi bi-collection-play-fill"></i> {{ count($modules) }} Modul Tersedia
                            </span>
                            <span class="zl-badge zl-badge-warning">
                                <i class="bi bi-phone-fill"></i> Bisa Diakses dari HP & Laptop
                            </span>
                        </div>

                        <h1 class="display-5 fw-bold text-dark mb-3">
                            Pilih <span class="text-primary text-decoration-underline">Materi Pembelajaran</span> Anda
                        </h1>

                        <p class="lead text-secondary mb-0">
                            Selamat datang di <strong>Zarnizar Learning</strong>. Silakan pilih modul pembelajaran Informatika Kelas XII yang sedang dipelajari di kelas. Setiap modul dilengkapi materi terstruktur, latihan interaktif, serta evaluasi otomatis.
                        </p>
                    </div>

                    <div class="col-lg-4">
                        <div class="p-4 bg-light rounded-3 border border-2 border-dark">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                    <i class="bi bi-person-workspace fs-4"></i>
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Guru Pengampu</div>
                                    <div class="fw-bold text-dark fs-6">{{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }}</div>
                                    <div class="small text-secondary">{{ $meta['pengajar']['sekolah'] ?? 'SMA Negeri 4 Tasikmalaya' }}</div>
                                </div>
                            </div>
                            <div class="small text-secondary border-top border-secondary-subtle pt-2 mb-0">
                                <i class="bi bi-check2-circle text-success"></i> Tanpa login — progres belajar, LKPD, CV, dan nilai tersimpan otomatis di browser perangkat Anda.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MENU MODUL PEMBELAJARAN -->
            <section id="menu-modul" class="mb-5">
                <div class="mb-4">
                    <span class="zl-badge zl-badge-warning mb-2">Menu Pembelajaran</span>
                    <h2 class="h3 fw-bold text-dark mb-1">Daftar Modul Informatika Kelas XII</h2>
                    <p class="text-secondary mb-0">Klik salah satu kartu modul di bawah ini untuk mulai belajar.</p>
                </div>

                <div class="row g-4">
                    @foreach($modules as $mod)
                    <div class="col-lg-6">
                        <div class="zl-card zl-card-hover p-4 p-md-5 h-100 bg-white d-flex flex-column justify-content-between">
                            <div>
                                <!-- Header Badges -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <span class="zl-badge {{ $mod['semester_badge'] }}">{{ $mod['semester'] }}</span>
                                    <span class="badge bg-dark text-white font-mono px-3 py-2">{{ $mod['durasi'] }}</span>
                                </div>

                                <!-- Icon + Title -->
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="{{ $mod['icon_bg'] }} text-white p-3 rounded-3 border border-2 border-dark shadow-sm flex-shrink-0">
                                        <i class="bi {{ $mod['icon'] }} fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="h4 fw-bold text-dark mb-1">{{ $mod['judul'] }}</h3>
                                        <div class="small text-muted fw-semibold">
                                            <i class="bi bi-lightning-charge-fill text-warning"></i> {{ $mod['perangkat'] }}
                                        </div>
                                    </div>
                                </div>

                                <p class="text-secondary small mb-3">{{ $mod['ringkasan'] }}</p>

                                <!-- Highlights -->
                                <div class="bg-light p-3 rounded-3 border border-1 border-secondary-subtle mb-3">
                                    <div class="fw-bold small text-dark text-uppercase mb-2" style="font-size: 0.72rem;">Yang Akan Dipelajari:</div>
                                    <ul class="list-unstyled mb-0 small text-secondary">
                                        @foreach($mod['fitur'] as $fitur)
                                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-1"></i> {{ $fitur }}</li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- Live Progress Box -->
                                <div class="p-3 rounded-3 border border-2 border-dark bg-white mb-4">
                                    <div class="d-flex justify-content-between align-items-center small mb-1">
                                        <span class="fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Progres Anda di Modul Ini</span>
                                        <span id="hub-prog-text-{{ $mod['key'] }}" class="fw-bold text-primary">0% Selesai</span>
                                    </div>
                                    <div class="progress border border-dark rounded-pill mb-2" style="height: 10px; background: #e2e8f0;">
                                        <div id="hub-prog-bar-{{ $mod['key'] }}" class="progress-bar bg-success" role="progressbar" style="width: 0%;"></div>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 small text-secondary">
                                        <span id="hub-prog-count-{{ $mod['key'] }}">0 dari {{ $mod['total_unit'] }} {{ $mod['unit_label'] }} Selesai</span>
                                        <span id="hub-assess-{{ $mod['key'] }}" class="badge text-bg-light border">Asesmen: Belum</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions & Shortcuts -->
                            <div>
                                <a href="{{ $mod['url'] }}" class="zl-btn {{ $mod['cta_class'] }} w-100 py-3 fs-6 mb-3">
                                    <i class="bi bi-box-arrow-in-right"></i> {{ $mod['cta'] }}
                                </a>

                                @if(!empty($mod['shortcuts']))
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($mod['shortcuts'] as $sc)
                                    <a href="{{ $sc['url'] }}" class="btn btn-sm btn-outline-dark border-2 flex-fill">
                                        <i class="bi {{ $sc['icon'] }}"></i> {{ $sc['label'] }}
                                    </a>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top border-2 border-dark py-4 mt-4">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="fw-bold fs-5 text-dark mb-1">
                        <i class="bi bi-mortarboard-fill text-primary me-1"></i> Zarnizar Learning
                    </div>
                    <p class="text-muted small mb-0">
                        SMA Negeri 4 Tasikmalaya • Guru Pengampu: <strong>{{ $meta['pengajar']['nama'] ?? 'Nizar Suryadi, S.T.' }}</strong>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex flex-wrap justify-content-md-end gap-2 mb-1">
                        <a href="{{ route('pembelajaran.plb.index') }}" class="badge text-bg-success text-decoration-none">Bab 6 PLB (Sem. Genap)</a>
                        <a href="{{ route('pembelajaran.python.index') }}" class="badge text-bg-primary text-decoration-none">Membaca Kode Python</a>
                        <a href="{{ url('/') }}" class="badge text-bg-dark text-decoration-none">Website Utama</a>
                    </div>
                    <div class="small text-secondary">&copy; {{ date('Y') }} zarnizar.com</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            function readStorage(key) {
                try {
                    const raw = localStorage.getItem(key);
                    return raw ? JSON.parse(raw) : null;
                } catch (e) {
                    return null;
                }
            }

            function renderModuleProgress(key, completed, total, unitLabel, assessment) {
                const pct = total > 0 ? Math.round((completed / total) * 100) : 0;
                const bar = document.getElementById('hub-prog-bar-' + key);
                const text = document.getElementById('hub-prog-text-' + key);
                const count = document.getElementById('hub-prog-count-' + key);
                const assess = document.getElementById('hub-assess-' + key);

                if (bar) bar.style.width = pct + '%';
                if (text) text.textContent = pct + '% Selesai';
                if (count) count.textContent = completed + ' dari ' + total + ' ' + unitLabel + ' Selesai';
                if (assess && assessment) {
                    assess.className = 'badge ' + (assessment.kktp_passed ? 'text-bg-success' : 'text-bg-warning');
                    assess.textContent = 'Asesmen: ' + assessment.score + '/100';
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                const plbState = readStorage('zl_pembelajaran_plb_v1');
                if (plbState) {
                    const done = Array.isArray(plbState.completed_weeks) ? plbState.completed_weeks.length : 0;
                    renderModuleProgress('plb', done, 7, 'Minggu', plbState.assessment);
                }

                const pyState = readStorage('zl_pembelajaran_v1');
                if (pyState) {
                    const done = Array.isArray(pyState.completed_meetings) ? pyState.completed_meetings.length : 0;
                    renderModuleProgress('python', done, 4, 'Pertemuan', pyState.assessment);
                }
            });
        })();
    </script>
</body>
</html>
