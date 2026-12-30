<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-marketing-head
        :title="'Curriculum Vitae (CV) & Profil Rekam Jejak — '.($profile->name ?? 'Nizar Suryadi, S.T.').' | Zarnizar'"
        :description="'Curriculum Vitae (CV), profil lengkap, keahlian teknis (tech stack), riwayat pengalaman mengajar & rekayasa perangkat lunak, serta karya inovasi digital oleh Nizar Suryadi, S.T. (Guru Informatika SMAN 4 Tasikmalaya).'"
        :canonical="url()->current()"
        :settings="$settings"
    />

    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ Storage::url($settings['favicon']) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <!-- Fonts: Plus Jakarta Sans & JetBrains Mono (identik dengan Beranda) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        /* Clean Print Styles for A4 Curriculum Vitae (CV) */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm;
            }

            *, *:before, *:after {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            html, body {
                background: #ffffff !important;
                background-image: none !important;
                color: #0f172a !important;
                font-size: 10pt !important;
                line-height: 1.45 !important;
            }

            .no-print,
            .sales-nav,
            .sales-skip-link,
            .sales-contact,
            footer {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .zn-card {
                box-shadow: none !important;
                transform: none !important;
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
            }

            .print-break-inside-avoid {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            header, section {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
                background: #ffffff !important;
                background-image: none !important;
                border-bottom: 1px solid #cbd5e1 !important;
            }

            a {
                text-decoration: none !important;
                color: #0f172a !important;
            }

            p, h1, h2, h3, h4, span, div {
                orphans: 3;
                widows: 3;
            }
        }
    </style>
</head>

<body class="zn-body zn-page antialiased flex flex-col min-h-screen">

    <a href="#main-content" class="sales-skip-link">Langsung ke isi</a>
    <x-sales-navigation />

    <main id="main-content" class="flex-1">

        <!-- Print-Only Formal A4 CV Header -->
        <div class="hidden print-only mb-6 pb-4" style="border-bottom: 2px solid #0f172a;">
            <div class="flex justify-between items-start gap-4">
                <div>
                    <span class="inline-block border border-slate-800 px-2 py-0.5 text-[9px] font-bold uppercase tracking-widest bg-slate-100 mb-1">
                        CURRICULUM VITAE (CV)
                    </span>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                        {{ $profile->name ?? 'Nizar Suryadi, S.T.' }}
                    </h1>
                    <p class="text-xs font-semibold text-slate-700 mt-0.5">
                        Guru Informatika SMAN 4 Tasikmalaya · Software Engineer · Pengembang Ekosistem Digital Pendidikan
                    </p>
                </div>
                <div class="text-right text-[11px] text-slate-700 leading-snug">
                    <div><strong>Domisili:</strong> {{ $profile->location ?? 'Kota Tasikmalaya' }}</div>
                    <div><strong>Email:</strong> {{ $profile->email ?? 'nizarsuryadi89@gmail.com' }}</div>
                    <div><strong>WhatsApp:</strong> +62 899-9770-477</div>
                    <div><strong>Portofolio:</strong> zarnizar.com</div>
                </div>
            </div>
        </div>

        <!-- HERO HEADER: Precision Technical Grid (identik dengan Beranda & Artikel) -->
        <header class="zn-tech-grid py-12 lg:py-16" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);">
            <div class="sales-shell">

                <!-- Top Bar: Breadcrumb & Mode Badge -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-7 no-print">
                    <a href="{{ route('site.home') }}" class="zn-btn zn-btn-outline !py-1.5 !px-3.5 text-xs">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                    <span class="zn-pill-neutral">
                        <i class="bi bi-file-earmark-person" aria-hidden="true"></i>
                        Mode Curriculum Vitae (CV) &amp; Portofolio
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <!-- Main Identity Copy -->
                    <div class="lg:col-span-8">
                        <span class="zn-pill mb-4">
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                            CURRICULUM VITAE &amp; REKAM JEJAK
                        </span>

                        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1] mb-4" style="color: var(--zn-text);">
                            {{ $profile->name ?? 'Nizar Suryadi, S.T.' }}
                        </h1>

                        <p class="text-base sm:text-lg leading-relaxed mb-7 max-w-3xl" style="color: var(--zn-muted);">
                            Guru Informatika SMA Negeri 4 Tasikmalaya · Praktisi Rekayasa Perangkat Lunak · Pengembang Ekosistem Digital Pendidikan (<strong style="color: var(--zn-text);">SASTI</strong> &amp; <strong style="color: var(--zn-text);">Zarnizar Learning</strong>) · Peserta Apresiasi GTK 2026 Kategori Dedikatif.
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center gap-3 no-print">
                            <button type="button" onclick="window.print()" class="zn-btn zn-btn-primary cursor-pointer">
                                <i class="bi bi-printer-fill"></i>
                                <span>Cetak CV / Simpan PDF</span>
                            </button>

                            @if($profile && $profile->cv_file)
                                <a href="{{ Storage::url($profile->cv_file) }}" target="_blank" rel="noopener noreferrer" class="zn-btn zn-btn-outline">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span>Unduh File CV</span>
                                </a>
                            @endif

                            <a href="https://wa.me/628999770477" target="_blank" rel="noopener noreferrer" class="zn-btn zn-btn-outline">
                                <i class="bi bi-whatsapp"></i>
                                <span>Hubungi via WhatsApp</span>
                            </a>

                            <div class="flex items-center gap-2">
                                @foreach($socialLinks as $link)
                                    <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                        class="w-10 h-10 rounded-xl flex items-center justify-center no-underline transition"
                                        style="background-color: var(--zn-surface); border: 1px solid var(--zn-border-strong); color: var(--zn-text);"
                                        title="{{ $link->platform ?? $link->name ?? 'Social' }}">
                                        <i class="{{ $link->icon ?? 'bi bi-link-45deg' }}"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <p class="text-xs mt-4 no-print flex items-center gap-1.5" style="color: var(--zn-subtle);">
                            <i class="bi bi-info-circle" style="color: var(--zn-accent);"></i>
                            <span>Tips: Klik <strong style="color: var(--zn-text);">"Cetak CV / Simpan PDF"</strong> untuk mencetak langsung atau menyimpannya sebagai file PDF Curriculum Vitae standar A4 siap pakai.</span>
                        </p>
                    </div>

                    <!-- Right Compact Contact Snapshot Card -->
                    <aside class="lg:col-span-4 zn-card p-5 space-y-3.5" aria-label="Ringkasan kontak dan identitas">
                        <div class="flex items-center justify-between pb-3" style="border-bottom: 1px solid var(--zn-border);">
                            <span class="zn-font-mono text-xs font-semibold" style="color: var(--zn-muted);">profile.metadata</span>
                            <span class="zn-font-mono text-[11px] font-semibold px-2 py-0.5 rounded-full" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">● AVAILABLE</span>
                        </div>

                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <div class="p-3 rounded-lg print-break-inside-avoid" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                <div class="zn-font-mono text-[10px] uppercase tracking-wider mb-0.5" style="color: var(--zn-subtle);">DOMISILI</div>
                                <div class="font-semibold" style="color: var(--zn-text);">{{ $profile->location ?? 'Kota Tasikmalaya, Jawa Barat' }}</div>
                            </div>

                            <div class="p-3 rounded-lg print-break-inside-avoid" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                <div class="zn-font-mono text-[10px] uppercase tracking-wider mb-0.5" style="color: var(--zn-subtle);">EMAIL RESMI</div>
                                <div class="font-semibold truncate" style="color: var(--zn-text);">{{ $profile->email ?? 'nizarsuryadi89@gmail.com' }}</div>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div class="p-3 rounded-lg print-break-inside-avoid" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                    <div class="zn-font-mono text-[10px] uppercase tracking-wider mb-0.5" style="color: var(--zn-subtle);">WHATSAPP</div>
                                    <div class="font-semibold text-xs" style="color: var(--zn-text);">+62 899-9770-477</div>
                                </div>
                                <div class="p-3 rounded-lg print-break-inside-avoid" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                    <div class="zn-font-mono text-[10px] uppercase tracking-wider mb-0.5" style="color: var(--zn-subtle);">PORTAL</div>
                                    <div class="font-semibold text-xs" style="color: var(--zn-accent);">zarnizar.com</div>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>

            </div>
        </header>

        <!-- SECTION 01 & 02: About & Tech Stack -->
        <section class="py-14 lg:py-20" style="background-color: var(--zn-bg); border-bottom: 1px solid var(--zn-border);">
            <div class="sales-shell">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                    <!-- 01: Executive Summary / About -->
                    <div id="about" class="lg:col-span-6 zn-card p-6 sm:p-8 print-break-inside-avoid">
                        <p class="sales-eyebrow mb-1">01 // PROFIL GURU &amp; DEVELOPER</p>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mb-3" style="color: var(--zn-text);">
                            Ringkasan Eksekutif
                        </h2>

                        <span class="zn-pill mb-5">
                            Guru Informatika SMAN 4 Tasikmalaya · GTK 2026 Dedikatif
                        </span>

                        <div class="text-sm sm:text-base leading-relaxed whitespace-pre-line text-justify" style="color: var(--zn-muted);">
                            {{ $profile->description ?? 'Guru Informatika di SMAN 4 Tasikmalaya dengan dedikasi mengintegrasikan teknologi dan rekayasa perangkat lunak dalam ekosistem pembelajaran modern. Berpengalaman dalam merancang sistem informasi manajemen sekolah, media pembelajaran koding interaktif, dan transformasi digital yang berdampak nyata bagi guru dan siswa.' }}
                        </div>
                    </div>

                    <!-- 02: Tech Stack -->
                    <div id="skills" class="lg:col-span-6 zn-card p-6 sm:p-8">
                        <p class="sales-eyebrow mb-1">02 // TECH STACK</p>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mb-2" style="color: var(--zn-text);">
                            Kompetensi Teknis &amp; Pengembangan Sistem
                        </h2>
                        <p class="text-xs sm:text-sm mb-6" style="color: var(--zn-muted);">
                            Teknologi utama yang digunakan dalam pengajaran Informatika serta pengembangan sistem produksi.
                        </p>

                        @if($skills->isEmpty())
                            <div class="p-8 rounded-xl text-center zn-font-mono text-sm" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border); color: var(--zn-muted);">
                                NO MODULES LOADED.
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach($skills as $skill)
                                    <div class="p-4 rounded-xl transition print-break-inside-avoid" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <div class="w-9 h-9 rounded-lg flex items-center justify-center text-lg" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                                @if($skill->icon)
                                                    <i class="{{ $skill->icon }}"></i>
                                                @else
                                                    <i class="bi bi-cpu"></i>
                                                @endif
                                            </div>
                                            @if($skill->percentage)
                                                <span class="zn-font-mono text-sm font-bold" style="color: var(--zn-text);">{{ $skill->percentage }}%</span>
                                            @endif
                                        </div>

                                        <div class="font-bold text-sm mb-1.5" style="color: var(--zn-text);">{{ $skill->name }}</div>

                                        @if($skill->percentage)
                                            <div class="w-full h-1.5 rounded-full overflow-hidden mb-2.5" style="background-color: var(--zn-border);">
                                                <div class="h-full rounded-full" style="width: {{ min(100, max(0, (int) $skill->percentage)) }}%; background-color: var(--zn-accent);"></div>
                                            </div>
                                        @endif

                                        @if($skill->category)
                                            <span class="zn-pill-neutral !py-0.5 !px-2 !text-[10px]">{{ strtoupper($skill->category) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </section>

        <!-- SECTION 03: Experience & Education -->
        <section class="py-14 lg:py-20" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);" id="experience">
            <div class="sales-shell">
                <div class="max-w-2xl mb-10">
                    <p class="sales-eyebrow mb-1">03 // SYSTEM LOGS (EXP)</p>
                    <h2 class="text-2xl sm:text-4xl font-bold tracking-tight mb-2" style="color: var(--zn-text);">
                        Riwayat Pengalaman &amp; Pendidikan
                    </h2>
                    <p class="text-sm m-0" style="color: var(--zn-muted);">
                        Rekam jejak profesional di dunia pendidikan Informatika, manajemen sarana digital sekolah, dan rekayasa perangkat lunak.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                    <!-- Experience Timeline -->
                    <div>
                        <div class="flex items-center gap-2.5 pb-3 mb-6" style="border-bottom: 1px solid var(--zn-border);">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                <i class="bi bi-briefcase-fill"></i>
                            </span>
                            <h3 class="text-lg font-bold tracking-tight m-0" style="color: var(--zn-text);">
                                Pengalaman Profesional
                            </h3>
                            <span class="zn-font-mono text-[11px] ml-auto" style="color: var(--zn-subtle);">WORK_HISTORY</span>
                        </div>

                        <div class="space-y-5">
                            @forelse($experiences as $exp)
                                <div class="relative pl-6 print-break-inside-avoid" style="border-left: 2px solid var(--zn-border-strong);">
                                    <span class="absolute -left-[6px] top-1.5 w-2.5 h-2.5 rounded-full" style="background-color: var(--zn-accent); box-shadow: 0 0 0 4px var(--zn-surface);"></span>

                                    <div class="zn-card p-5">
                                        <span class="zn-pill-neutral mb-2.5">
                                            {{ \Carbon\Carbon::parse($exp->start_date)->format('M Y') }} —
                                            @if($exp->is_current)
                                                PRESENT
                                            @else
                                                {{ $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : 'PRESENT' }}
                                            @endif
                                        </span>
                                        <h4 class="text-base sm:text-lg font-bold mb-0.5" style="color: var(--zn-text);">{{ $exp->position }}</h4>
                                        <div class="text-xs sm:text-sm font-semibold mb-2.5" style="color: var(--zn-accent);">{{ $exp->organization }}</div>
                                        @if($exp->description)
                                            <p class="text-xs sm:text-sm leading-relaxed m-0 text-justify" style="color: var(--zn-muted);">{{ $exp->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm italic" style="color: var(--zn-subtle);">Belum ada data pengalaman.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Education Cards -->
                    <div id="education">
                        <div class="flex items-center gap-2.5 pb-3 mb-6" style="border-bottom: 1px solid var(--zn-border);">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                <i class="bi bi-mortarboard-fill"></i>
                            </span>
                            <h3 class="text-lg font-bold tracking-tight m-0" style="color: var(--zn-text);">
                                Riwayat Pendidikan
                            </h3>
                            <span class="zn-font-mono text-[11px] ml-auto" style="color: var(--zn-subtle);">TRAINING_DATA</span>
                        </div>

                        <div class="space-y-5">
                            @forelse($educations as $edu)
                                <div class="zn-card p-5 sm:p-6 print-break-inside-avoid" style="background-color: var(--zn-surface-subtle);">
                                    <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                        <h4 class="text-base sm:text-lg font-bold m-0" style="color: var(--zn-text);">{{ $edu->institution }}</h4>
                                        <span class="zn-pill shrink-0">
                                            {{ $edu->start_year }} — {{ $edu->end_year ?? 'NOW' }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-semibold pb-3 mb-3" style="color: var(--zn-accent); border-bottom: 1px solid var(--zn-border);">
                                        {{ $edu->degree }} in {{ $edu->field }}
                                    </div>
                                    @if($edu->description)
                                        <p class="text-xs sm:text-sm leading-relaxed m-0 text-justify" style="color: var(--zn-muted);">{{ $edu->description }}</p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm italic" style="color: var(--zn-subtle);">Belum ada data pendidikan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 04: Portofolio & Rekam Jejak Karya Digital -->
        <section class="py-14 lg:py-20" style="background-color: var(--zn-bg); border-bottom: 1px solid var(--zn-border);" id="portofolio-karya">
            <div class="sales-shell">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <p class="sales-eyebrow mb-1">04 // REKAM JEJAK DIGITAL &amp; INOVASI</p>
                        <h2 class="text-2xl sm:text-4xl font-bold tracking-tight m-0" style="color: var(--zn-text);">
                            Portofolio &amp; Karya Inovasi
                        </h2>
                    </div>
                    <p class="text-sm max-w-md m-0" style="color: var(--zn-muted);">
                        Kumpulan sistem informasi manajemen sekolah, media pembelajaran interaktif, serta aplikasi yang telah dibangun dan diimplementasikan.
                    </p>
                </div>

                <!-- Showcase Unggulan: SASTI, Zarnizar Learning, GTK 2026 -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <!-- Card 1: SASTI -->
                    <article class="zn-card zn-card-hover p-6 flex flex-col justify-between gap-4 print-break-inside-avoid">
                        <div>
                            <span class="zn-pill mb-3">EKOSISTEM SEKOLAH</span>
                            <h3 class="text-xl font-bold tracking-tight mb-2" style="color: var(--zn-text);">SASTI Patas</h3>
                            <p class="text-sm leading-relaxed m-0" style="color: var(--zn-muted);">
                                Sistem Administrasi &amp; Sarana Terintegrasi SMAN 4 Tasikmalaya. Mengelola digitalisasi persuratan, inventaris, presensi, dan layanan sekolah terpadu.
                            </p>
                        </div>
                        <a href="{{ route('site.home') }}#portfolio" class="zn-font-mono text-xs font-semibold no-underline inline-flex items-center gap-1 no-print" style="color: var(--zn-accent);">
                            Lihat Dokumentasi Proyek <span aria-hidden="true">→</span>
                        </a>
                    </article>

                    <!-- Card 2: Zarnizar Learning -->
                    <article class="zn-card zn-card-hover p-6 flex flex-col justify-between gap-4 print-break-inside-avoid">
                        <div>
                            <span class="zn-pill mb-3">MEDIA PEMBELAJARAN</span>
                            <h3 class="text-xl font-bold tracking-tight mb-2" style="color: var(--zn-text);">Zarnizar Learning</h3>
                            <p class="text-sm leading-relaxed m-0" style="color: var(--zn-muted);">
                                Portal pembelajaran interaktif untuk siswa SMA — mencakup proyek Praktik Lintas Bidang (PLB) berbasis smartphone dan Visual Code Tracer Python.
                            </p>
                        </div>
                        <a href="{{ route('pembelajaran.index') }}" class="zn-font-mono text-xs font-semibold no-underline inline-flex items-center gap-1 no-print" style="color: var(--zn-accent);">
                            Buka Portal Pembelajaran <span aria-hidden="true">→</span>
                        </a>
                    </article>

                    <!-- Card 3: GTK 2026 -->
                    <article class="zn-card zn-card-hover p-6 flex flex-col justify-between gap-4 print-break-inside-avoid">
                        <div>
                            <span class="zn-pill-neutral mb-3">PRAKTIK BAIK</span>
                            <h3 class="text-xl font-bold tracking-tight mb-2" style="color: var(--zn-text);">Apresiasi GTK 2026</h3>
                            <p class="text-sm leading-relaxed m-0" style="color: var(--zn-muted);">
                                Karya inovasi dan pengabdian guru Informatika dalam transformasi digital sekolah berjudul <em>"Dari Kebutuhan Menjadi Pengabdian"</em>.
                            </p>
                        </div>
                        <a href="{{ route('gtk2026') }}" class="zn-font-mono text-xs font-semibold no-underline inline-flex items-center gap-1 no-print" style="color: var(--zn-accent);">
                            Buka Presentasi Slide <span aria-hidden="true">→</span>
                        </a>
                    </article>
                </div>

                <!-- Portfolio Projects Grid -->
                @if(isset($portfolios) && $portfolios->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($portfolios as $item)
                            <article class="zn-card zn-card-hover overflow-hidden flex flex-col group print-break-inside-avoid">
                                @if($item->image)
                                    <div class="h-48 relative overflow-hidden" style="background-color: var(--zn-surface-subtle); border-bottom: 1px solid var(--zn-border);">
                                        <x-storage-image :path="$item->image" loading="lazy" alt="{{ $item->title }}"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300" />
                                        @if($item->date)
                                            <div class="absolute top-3 right-3 zn-font-mono text-[11px] font-semibold px-2.5 py-1 rounded-md" style="background: rgba(15, 23, 42, 0.85); color: #f8fafc;">
                                                {{ \Carbon\Carbon::parse($item->date)->format('M Y') }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-2.5 zn-font-mono text-[11px]">
                                            <span class="px-2 py-0.5 rounded font-semibold" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                                {{ strtoupper($item->category ?? 'PORTFOLIO') }}
                                            </span>
                                            @if(!$item->image && $item->date)
                                                <span style="color: var(--zn-subtle);">{{ \Carbon\Carbon::parse($item->date)->format('M Y') }}</span>
                                            @endif
                                        </div>
                                        <h3 class="text-lg font-bold tracking-tight mb-2">
                                            <a href="{{ route('portfolio.show', $item->slug) }}" class="no-underline transition" style="color: var(--zn-text);">
                                                {{ $item->title }}
                                            </a>
                                        </h3>
                                        <p class="text-xs sm:text-sm leading-relaxed line-clamp-3 m-0" style="color: var(--zn-muted);">
                                            {{ Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('><', '> <', $item->description)))), 120) }}
                                        </p>
                                    </div>
                                    <div class="pt-4 flex items-center justify-between no-print" style="border-top: 1px solid var(--zn-border);">
                                        <span class="zn-font-mono text-[11px]" style="color: var(--zn-subtle);">CASE STUDY</span>
                                        <a href="{{ route('portfolio.show', $item->slug) }}" class="text-xs font-semibold inline-flex items-center gap-1 no-underline" style="color: var(--zn-accent);">
                                            Detail Karya <span aria-hidden="true">→</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- Discussion & Contact Section -->
        <x-sales-contact source="profile" />

    </main>

    <!-- FOOTER (identik dengan Beranda & Artikel) -->
    <footer class="py-12" style="background-color: #090d16; color: #f8fafc; border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="sales-shell">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="zn-brand-emblem">Z/</span>
                        <span class="text-lg font-bold tracking-tight">{{ $profile->name ?? 'Nizar Suryadi, S.T.' }}</span>
                    </div>
                    <p class="text-xs text-slate-400 m-0">
                        Guru Informatika SMAN 4 Tasikmalaya · Media Pembelajaran &amp; Inovasi Digital
                    </p>
                </div>

                <div class="flex flex-wrap gap-x-5 gap-y-2 text-xs font-medium">
                    <a href="{{ route('site.home') }}" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <a href="{{ route('pembelajaran.index') }}" class="text-slate-300 hover:text-white no-underline">Portal Pembelajaran</a>
                    <a href="{{ route('pembelajaran.plb.index') }}" class="text-slate-300 hover:text-white no-underline">Bab 6 PLB</a>
                    <a href="{{ route('gtk2026') }}" class="text-slate-300 hover:text-white no-underline">GTK 2026</a>
                    <a href="{{ route('profil') }}" class="text-white font-semibold no-underline">Profil &amp; CV</a>
                    <a href="{{ route('services') }}" class="text-slate-300 hover:text-white no-underline">Jasa Aplikasi</a>
                    <a href="{{ route('kulapos') }}" class="text-slate-300 hover:text-white no-underline">KulaPOS</a>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="zn-font-mono text-xs text-slate-500">
                    &copy; {{ date('Y') }} {{ $profile->name ?? 'Nizar Suryadi, S.T.' }} • zarnizar.com
                </div>

                <div class="flex items-center gap-3">
                    @foreach($socialLinks as $link)
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-300 hover:text-white transition"
                            style="border: 1px solid rgba(255,255,255,0.14); background: rgba(255,255,255,0.04);"
                            title="{{ $link->platform ?? $link->name ?? 'Social' }}">
                            <i class="{{ $link->icon ?? 'bi bi-link-45deg' }}"></i>
                        </a>
                    @endforeach
                    <a href="{{ route('login') }}" class="zn-font-mono text-xs text-slate-400 hover:text-white underline underline-offset-4 ml-2">
                        Admin
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
