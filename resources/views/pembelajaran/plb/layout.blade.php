<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Zarnizar Learning — Bab 6 Praktik Lintas Bidang (Semester Genap)')</title>
    <meta name="description" content="@yield('meta_description', 'Microsite pembelajaran interaktif Bab 6 Praktik Lintas Bidang Informatika Kelas XII SMA Negeri 4 Tasikmalaya: Solusi Digital UMKM & Kesiapan Pasca-SMA berbasis HP.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Zarnizar">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Zarnizar Learning — Bab 6 Praktik Lintas Bidang')">
    <meta property="og:description" content="@yield('meta_description', 'Pembelajaran Informatika Kelas XII Semester Genap SMA Negeri 4 Tasikmalaya sesuai Kaldik Prov. Jawa Barat 2026/2027.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('structured_data')

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts: Space Grotesk & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons & Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scoped Styles & PLB Interactive Engine -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/pembelajaran.css', 'resources/css/pembelajaran-plb.css', 'resources/js/pembelajaran-plb.js'])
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
    @stack('styles')
</head>
<body class="zl-app">

    <!-- Top LocalStorage Notice Banner -->
    <div class="bg-dark text-white py-2 px-3 zl-no-print border-bottom border-black">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-phone-fill text-warning"></i>
                <span><strong>Ramah HP (100% Mobile):</strong> Progres belajar, catatan LKPD, CV, & nilai kuis tersimpan otomatis di browser HP ini.</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 plb-trigger-reset" style="font-size: 0.75rem;">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Progres PLB
                </button>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="zl-navbar zl-no-print">
        <div class="container py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <!-- Brand -->
                <a href="{{ route('pembelajaran.index') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                    <div class="bg-success text-white p-2 rounded-3 border border-2 border-dark shadow-sm">
                        <i class="bi bi-kanban-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 lh-1 text-dark">Zarnizar Learning <span class="badge bg-warning text-dark border border-dark ms-1" style="font-size: 0.65rem;">SEM. GENAP</span></div>
                        <div class="text-muted" style="font-size: 0.75rem; letter-spacing: 0.04em;">BAB 6 PLB • INFORMATIKA XII • SMAN 4 TASIKMALAYA</div>
                    </div>
                </a>

                <!-- Nav Links -->
                <nav class="d-flex align-items-center flex-wrap gap-2">
                    <a href="{{ route('pembelajaran.index') }}" class="btn btn-sm btn-outline-secondary border-2 fw-semibold">
                        <i class="bi bi-grid-1x2"></i> Menu Modul
                    </a>

                    <a href="{{ route('pembelajaran.plb.index') }}" class="btn btn-sm {{ request()->routeIs('pembelajaran.plb.index') ? 'btn-primary text-white border-2 border-dark shadow-sm fw-bold' : 'btn-outline-dark border-2' }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>

                    <!-- 7 Minggu Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-dark border-2 dropdown-toggle {{ request()->routeIs('pembelajaran.plb.minggu') ? 'active fw-bold' : '' }}" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-calendar3"></i> Minggu (1–7)
                        </button>
                        <ul class="dropdown-menu border-2 border-dark shadow" style="min-width: 280px;">
                            <li><h6 class="dropdown-header text-uppercase fw-bold text-primary" style="font-size: 0.7rem;">Pra-Ramadan (11 Jan – 5 Feb 2027)</h6></li>
                            @foreach(array_slice(config('pembelajaran_plb.minggu', []), 0, 4, true) as $mId => $mItem)
                                <li>
                                    <a class="dropdown-item py-2 small" href="{{ route('pembelajaran.plb.minggu', $mId) }}">
                                        <strong>M{{ $mItem['nomor'] }}.</strong> {{ $mItem['judul_singkat'] }}
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="font-size: 0.7rem;">Ramadan (15 Feb – 5 Mar 2027)</h6></li>
                            @foreach(array_slice(config('pembelajaran_plb.minggu', []), 4, 3, true) as $mId => $mItem)
                                <li>
                                    <a class="dropdown-item py-2 small" href="{{ route('pembelajaran.plb.minggu', $mId) }}">
                                        <strong>M{{ $mItem['nomor'] }}.</strong> {{ $mItem['judul_singkat'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ route('pembelajaran.plb.lkpd') }}" class="btn btn-sm {{ request()->routeIs('pembelajaran.plb.lkpd') ? 'btn-info text-dark border-2 border-dark shadow-sm fw-bold' : 'btn-outline-dark border-2' }}">
                        <i class="bi bi-file-earmark-spreadsheet"></i> LKPD
                    </a>

                    <a href="{{ route('pembelajaran.plb.cv') }}" class="btn btn-sm {{ request()->routeIs('pembelajaran.plb.cv') ? 'btn-dark text-white border-2 border-dark shadow-sm fw-bold' : 'btn-outline-dark border-2' }}">
                        <i class="bi bi-person-vcard"></i> CV & Email
                    </a>

                    <a href="{{ route('pembelajaran.plb.asesmen') }}" class="btn btn-sm {{ request()->routeIs('pembelajaran.plb.asesmen') ? 'btn-warning text-dark border-2 border-dark shadow-sm fw-bold' : 'btn-outline-dark border-2' }}">
                        <i class="bi bi-clipboard-check"></i> Asesmen
                    </a>

                    <a href="{{ route('pembelajaran.plb.hasil') }}" class="btn btn-sm {{ request()->routeIs('pembelajaran.plb.hasil') ? 'btn-success text-white border-2 border-dark shadow-sm fw-bold' : 'btn-outline-dark border-2' }}">
                        <i class="bi bi-trophy"></i> Hasil
                    </a>

                    <div class="vr mx-1 d-none d-lg-block"></div>

                    <a href="{{ route('pembelajaran.python.index') }}" class="btn btn-sm btn-outline-primary border-2 fw-semibold">
                        <i class="bi bi-terminal"></i> Modul Python
                    </a>

                    <a href="{{ url('/') }}" class="btn btn-sm btn-light border border-2 border-dark text-secondary fw-semibold">
                        <i class="bi bi-arrow-left"></i> zarnizar.com
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-top border-2 border-dark py-4 mt-5 zl-no-print">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-mortarboard-fill text-success fs-4"></i>
                        <span class="fw-bold fs-5">Zarnizar Learning — Bab 6 PLB</span>
                    </div>
                    <p class="text-muted small mb-1">
                        Modul Semester Genap Informatika Kelas XII — <strong>Solusi Digital UMKM & Kesiapan Pasca-SMA</strong> (Kaldik Prov. Jabar TA 2026/2027).
                    </p>
                    <p class="text-muted small mb-0">
                        SMA Negeri 4 Tasikmalaya • Guru Pengampu: <strong>{{ config('pembelajaran_plb.meta.pengajar.nama', 'Nizar Suryadi, S.T.') }}</strong>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex flex-wrap justify-content-md-end gap-2 mb-2">
                        <a href="{{ route('pembelajaran.index') }}" class="badge text-bg-dark text-decoration-none">Menu Modul</a>
                        <a href="{{ route('pembelajaran.plb.index') }}" class="badge text-bg-light border text-decoration-none">Beranda PLB</a>
                        <a href="{{ route('pembelajaran.plb.lkpd') }}" class="badge text-bg-light border text-decoration-none">LKPD Digital</a>
                        <a href="{{ route('pembelajaran.plb.cv') }}" class="badge text-bg-light border text-decoration-none">CV ATS & Email</a>
                        <a href="{{ route('pembelajaran.plb.asesmen') }}" class="badge text-bg-light border text-decoration-none">Asesmen Akhir</a>
                        <a href="{{ route('pembelajaran.python.index') }}" class="badge text-bg-secondary text-decoration-none">Modul Python</a>
                        <a href="{{ url('/') }}" class="badge text-bg-primary text-decoration-none">Website Utama</a>
                    </div>
                    <div class="small text-secondary">
                        &copy; {{ date('Y') }} zarnizar.com. Dirancang khusus untuk bekal kuliah & dunia kerja siswa SMA.
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
