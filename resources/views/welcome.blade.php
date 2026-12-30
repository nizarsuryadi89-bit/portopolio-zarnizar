<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-marketing-head :title="($settings['sales_home_title'] ?? null) ?: 'Zarnizar | Pembelajaran Informatika, Python & Solusi Digital Tasikmalaya'" :description="($settings['sales_home_description'] ?? null) ?: 'Media pembelajaran Informatika dan Python untuk siswa, dokumentasi inovasi SASTI, serta jasa pengembangan aplikasi web untuk sekolah dan UMKM di Tasikmalaya.'" :canonical="route('site.home', request()->integer('blog_page') > 1 ? ['blog_page' => request()->integer('blog_page')] : [])" :settings="$settings" :robots="$search !== null && $search !== '' ? 'noindex, follow' : 'index, follow'" />
    @php
        $homeJsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => route('site.home').'#website',
                    'name' => 'Zarnizar',
                    'url' => route('site.home'),
                    'description' => 'Media pembelajaran Informatika dan Python untuk siswa, dokumentasi inovasi SASTI, serta jasa pengembangan aplikasi web untuk sekolah dan UMKM di Tasikmalaya.',
                    'inLanguage' => 'id-ID',
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('site.home').'?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'Person',
                    '@id' => route('profil').'#person',
                    'name' => $profile->name ?? 'Nizar Suryadi, S.T.',
                    'alternateName' => 'Zarnizar',
                    'url' => route('profil'),
                    'jobTitle' => 'Guru Informatika & Pengembang Aplikasi Web',
                    'worksFor' => [
                        '@type' => 'EducationalOrganization',
                        'name' => 'SMA Negeri 4 Tasikmalaya',
                    ],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Tasikmalaya',
                        'addressRegion' => 'Jawa Barat',
                        'addressCountry' => 'ID',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ Storage::url($settings['favicon']) }}">
    @endif

    <!-- Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="zn-body zn-page antialiased">

    <a href="#main-content" class="sales-skip-link">Langsung ke isi</a>
    <x-sales-navigation />

    <main id="main-content">
        @if($search === null || $search === '')
            <!-- HERO SECTION: Precision Technical Grid + Live Ecosystem Overview -->
            <header class="zn-tech-grid py-14 lg:py-20" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);">
                <div class="sales-shell">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                        <!-- Left Column: Copy -->
                        <div class="lg:col-span-7 space-y-5">
                            <div class="zn-pill">
                                <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                <span>TASIKMALAYA • INFORMATIKA &amp; REKAYASA WEB</span>
                            </div>

                            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1]" style="color: var(--zn-text);">
                                @if(!empty($settings['sales_home_headline']))
                                    {{ $settings['sales_home_headline'] }}
                                @else
                                    Ruang Belajar Koding, Logika &amp; <span style="color: var(--zn-accent);">Inovasi Teknologi</span>
                                @endif
                            </h1>

                            <p class="text-base sm:text-lg leading-relaxed max-w-2xl" style="color: var(--zn-muted);">
                                {{ ($settings['sales_home_intro'] ?? null) ?: 'Website personal dan ruang belajar interaktif: eksplorasi pemrograman, catatan teknologi pendidikan, serta dokumentasi karya dan inovasi digital oleh Nizar Suryadi, S.T.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <a href="{{ route('pembelajaran.index') }}" class="zn-btn zn-btn-primary">
                                    Masuk Zarnizar Learning <span aria-hidden="true">→</span>
                                </a>
                                <a href="#portfolio" class="zn-btn zn-btn-outline">
                                    Lihat Portofolio <span aria-hidden="true">↓</span>
                                </a>
                                <a href="#blog" class="zn-btn zn-btn-outline">
                                    Baca Artikel
                                </a>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 pt-2 text-xs">
                                <a href="{{ route('profil') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">
                                    Profil {{ $profile->name ?? 'Nizar Suryadi, S.T.' }} →
                                </a>
                                @if($profile && $profile->cv_file)
                                    <a href="{{ Storage::url($profile->cv_file) }}" target="_blank" rel="noopener noreferrer" class="zn-pill-neutral hover:opacity-80 transition">
                                        <i class="bi bi-download"></i> Download CV
                                    </a>
                                @else
                                    <a href="{{ route('profil') }}" class="zn-pill-neutral hover:opacity-80 transition">
                                        <i class="bi bi-printer"></i> Lihat &amp; Cetak CV
                                    </a>
                                @endif

                                @if($socialLinks->isNotEmpty())
                                    <div class="flex items-center gap-2">
                                        @foreach($socialLinks as $link)
                                            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                                class="w-8 h-8 rounded-lg flex items-center justify-center text-sm transition"
                                                style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border); color: var(--zn-muted);"
                                                title="{{ $link->name }}">
                                                <i class="{{ $link->icon ?? 'bi bi-link-45deg' }}"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Tech Stack Strip -->
                            <div class="pt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs zn-font-mono" style="border-top: 1px solid var(--zn-border); color: var(--zn-subtle);">
                                <span>STACK:</span>
                                <span>Laravel</span>
                                <span>Tailwind CSS</span>
                                <span>3D Web / Digital Twin</span>
                                <span>Android / KulaPOS</span>
                                <span>Python &amp; AI Literacy</span>
                            </div>
                        </div>

                        <!-- Right Column: Live Ecosystem Telemetry Card -->
                        <div class="lg:col-span-5">
                            <div class="zn-card p-5 space-y-3" style="background-color: var(--zn-surface-subtle);">
                                <div class="flex items-center justify-between pb-3" style="border-bottom: 1px solid var(--zn-border);">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400/50"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400/50"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400/50"></span>
                                        <span class="zn-font-mono text-xs ml-1" style="color: var(--zn-subtle);">ecosystem.status</span>
                                    </div>
                                    <span class="zn-font-mono text-[11px] font-semibold px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-500">● 4 ACTIVE</span>
                                </div>

                                <a href="{{ route('pembelajaran.index') }}" class="block p-3.5 rounded-xl transition no-underline" style="background-color: var(--zn-surface); border: 1px solid var(--zn-border);">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="zn-font-mono text-[11px] font-semibold" style="color: var(--zn-accent);">01 // SMAN 4 TASIKMALAYA</div>
                                            <div class="text-sm font-bold truncate" style="color: var(--zn-text);">Zarnizar Learning (PLB &amp; Python)</div>
                                            <div class="text-xs truncate" style="color: var(--zn-muted);">Portal 2 modul • 100% ramah HP</div>
                                        </div>
                                        <span class="zn-font-mono text-[11px] shrink-0 px-2 py-1 rounded" style="background-color: var(--zn-accent-soft); color: var(--zn-accent);">/pembelajaran</span>
                                    </div>
                                </a>

                                <a href="{{ route('gtk2026') }}" class="block p-3.5 rounded-xl transition no-underline" style="background-color: var(--zn-surface); border: 1px solid var(--zn-border);">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="zn-font-mono text-[11px] font-semibold" style="color: var(--zn-accent);">02 // INOVASI GTK 2026</div>
                                            <div class="text-sm font-bold truncate" style="color: var(--zn-text);">Ekosistem SASTI Terintegrasi</div>
                                            <div class="text-xs truncate" style="color: var(--zn-muted);">Presensi, BK, layanan &amp; orang tua</div>
                                        </div>
                                        <span class="zn-font-mono text-[11px] shrink-0 px-2 py-1 rounded" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border); color: var(--zn-muted);">/gtk2026</span>
                                    </div>
                                </a>

                                <a href="https://smknutasikmalaya.sch.id/campus-3d" target="_blank" rel="noopener noreferrer" class="block p-3.5 rounded-xl transition no-underline" style="background-color: var(--zn-surface); border: 1px solid var(--zn-border);">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="zn-font-mono text-[11px] font-semibold text-emerald-500">03 // SMKS NU TASIKMALAYA</div>
                                            <div class="text-sm font-bold truncate" style="color: var(--zn-text);">Digital Twin 3D &amp; Sarpras</div>
                                            <div class="text-xs truncate" style="color: var(--zn-muted);">5 gedung 3 lantai • 592 unit sarana</div>
                                        </div>
                                        <span class="zn-font-mono text-[11px] shrink-0 px-2 py-1 rounded bg-emerald-500/15 text-emerald-500">campus-3d ↗</span>
                                    </div>
                                </a>

                                <a href="{{ route('kulapos') }}" class="block p-3.5 rounded-xl transition no-underline" style="background-color: var(--zn-surface); border: 1px solid var(--zn-border);">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="zn-font-mono text-[11px] font-semibold" style="color: var(--zn-accent);">04 // PRODUK UMKM &amp; ERP</div>
                                            <div class="text-sm font-bold truncate" style="color: var(--zn-text);">KulaPOS &amp; Jasa Aplikasi Web</div>
                                            <div class="text-xs truncate" style="color: var(--zn-muted);">Kasir Android offline &amp; ERP percetakan</div>
                                        </div>
                                        <span class="zn-font-mono text-[11px] shrink-0 px-2 py-1 rounded" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border); color: var(--zn-muted);">/kulapos</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- POSITIONING SUMMARY: Apa itu Zarnizar? -->
            <section id="apa-itu-zarnizar" class="py-14" style="border-bottom: 1px solid var(--zn-border);" aria-labelledby="apa-itu-zarnizar-heading">
                <div class="sales-shell">
                    <div class="zn-card p-6 sm:p-8">
                        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
                            <div>
                                <p class="sales-eyebrow mb-1">ARCHITECTURE // 01</p>
                                <h2 id="apa-itu-zarnizar-heading" class="text-2xl sm:text-3xl font-bold tracking-tight m-0" style="color: var(--zn-text);">Apa itu Zarnizar?</h2>
                            </div>
                        </div>

                        <p class="text-sm sm:text-base leading-relaxed max-w-4xl mb-6" style="color: var(--zn-muted);">
                            <strong style="color: var(--zn-text);">Zarnizar</strong> adalah platform digital yang dikelola oleh <a href="{{ route('profil') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">Profil Nizar Suryadi, S.T.</a> di Tasikmalaya dengan tiga fokus utama: menyediakan <a href="{{ route('pembelajaran.index') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">media pembelajaran Informatika dan membaca kode Python</a> untuk siswa SMA/SMK, mendokumentasikan inovasi digitalisasi sekolah <a href="{{ route('gtk2026') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">SASTI SMA Negeri 4 Tasikmalaya</a>, serta melayani <a href="{{ route('services') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">jasa pengembangan aplikasi web dan sistem informasi</a> (termasuk <a href="{{ route('kulapos') }}" class="font-semibold underline underline-offset-4" style="color: var(--zn-accent);">KulaPOS</a>) bagi sekolah dan UMKM.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-5 rounded-xl" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                <div class="zn-font-mono text-xs font-semibold mb-2" style="color: var(--zn-accent);">01 / LEARNING</div>
                                <h3 class="text-base font-bold mb-1.5" style="color: var(--zn-text);">1. Pembelajaran Informatika &amp; Python</h3>
                                <p class="text-xs sm:text-sm leading-relaxed m-0" style="color: var(--zn-muted);">Portal modul interaktif ramah HP: Bab 6 Praktik Lintas Bidang (35 JP) serta Kurikulum 4 pertemuan (8 JP) membaca kode Python dengan visual tracer dan asesmen.</p>
                            </div>
                            <div class="p-5 rounded-xl" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                <div class="zn-font-mono text-xs font-semibold mb-2" style="color: var(--zn-accent);">02 / SCHOOL TECH</div>
                                <h3 class="text-base font-bold mb-1.5" style="color: var(--zn-text);">2. Inovasi Pendidikan SASTI</h3>
                                <p class="text-xs sm:text-sm leading-relaxed m-0" style="color: var(--zn-muted);">Dokumentasi ekosistem digital SMA Negeri 4 Tasikmalaya untuk administrasi, BK, pembelajaran, komunikasi orang tua, serta inovasi Digital Twin 3D sekolah.</p>
                            </div>
                            <div class="p-5 rounded-xl" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                                <div class="zn-font-mono text-xs font-semibold mb-2" style="color: var(--zn-accent);">03 / ENGINEERING</div>
                                <h3 class="text-base font-bold mb-1.5" style="color: var(--zn-text);">3. Solusi Digital &amp; Aplikasi Web</h3>
                                <p class="text-xs sm:text-sm leading-relaxed m-0" style="color: var(--zn-muted);">Pengembangan aplikasi web, ERP percetakan, sistem informasi sekolah, dan kasir Android offline KulaPOS di Tasikmalaya.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FEATURED LEARNING & INNOVATION BENTO -->
            <section id="pembelajaran-unggulan" class="sales-section sales-white">
                <div class="sales-shell">
                    <p class="sales-eyebrow">FEATURED MODULES // 02</p>
                    <h2 class="sales-heading">Media Pembelajaran &amp; Karya Inovasi Digital.</h2>
                    <div class="sales-grid sales-grid-two">
                        <!-- Card 1: Zarnizar Learning -->
                        <article class="sales-card sales-card-blue flex flex-col justify-between gap-6">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <span class="zn-font-mono text-[11px] font-semibold px-2.5 py-1 rounded-md" style="background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(147, 197, 253, 0.3);">
                                        <i class="bi bi-mortarboard-fill me-1"></i> ZARNIZAR LEARNING • KELAS XII
                                    </span>
                                    <span class="zn-font-mono text-[11px] text-emerald-400">● 2 MODUL AKTIF</span>
                                </div>
                                <h3 class="text-2xl sm:text-3xl font-bold tracking-tight mb-3">
                                    Portal Belajar Informatika: Bab 6 PLB &amp; Python.
                                </h3>
                                <p class="text-sm leading-relaxed mb-5">
                                    Siswa memilih sendiri modul yang dipelajari langsung dari HP: <strong>Bab 6 Praktik Lintas Bidang (UMKM &amp; Kesiapan Pasca-SMA)</strong> sesuai Kaldik Jabar atau <strong>Membaca Kode Python</strong> dengan Visual Code Tracer &amp; Playground.
                                </p>
                                <div class="grid grid-cols-2 gap-2.5 text-xs zn-font-mono text-slate-200">
                                    <div class="p-2.5 rounded-lg" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">✓ Simulator Google Sheets</div>
                                    <div class="p-2.5 rounded-lg" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">✓ LKPD Digital &amp; CV ATS</div>
                                    <div class="p-2.5 rounded-lg" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">✓ Visual Python Tracer</div>
                                    <div class="p-2.5 rounded-lg" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">✓ Asesmen KKTP 75 + PDF</div>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2.5">
                                <a href="{{ route('pembelajaran.index') }}" class="zn-btn zn-btn-primary flex-1">
                                    Buka Portal Pembelajaran →
                                </a>
                                <a href="{{ route('pembelajaran.plb.index') }}" class="zn-btn" style="background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid rgba(255,255,255,0.2);">
                                    Bab 6 PLB
                                </a>
                            </div>
                        </article>

                        <!-- Card 2: Inovasi GTK 2026 & Digital Twin -->
                        <article class="sales-card flex flex-col justify-between gap-6">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                    <span class="zn-pill">
                                        <i class="bi bi-award-fill"></i> INOVASI GTK 2026
                                    </span>
                                    <span class="zn-font-mono text-[11px]" style="color: var(--zn-subtle);">SASTI • SMAN 4</span>
                                </div>
                                <h3 class="text-2xl sm:text-3xl font-bold tracking-tight mb-3">
                                    Dari Kebutuhan Menjadi Pengabdian.
                                </h3>
                                <p class="text-sm leading-relaxed mb-5">
                                    Praktik baik dan karya inovasi digital pendidikan: <strong style="color: var(--zn-text);">SASTI (Sistem Aplikasi Sekolah Terintegrasi SMAN 4 Tasikmalaya)</strong>. Menjawab kendala operasional nyata di sekolah melalui transformasi digital berbasis kemandirian.
                                </p>
                                <div class="grid grid-cols-2 gap-2.5 text-xs zn-font-mono" style="color: var(--zn-muted);">
                                    <div class="p-2.5 rounded-lg" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">✓ Naskah Praktik Baik</div>
                                    <div class="p-2.5 rounded-lg" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">✓ Video Dokumentasi</div>
                                    <div class="p-2.5 rounded-lg" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">✓ Bukti Karya &amp; Dampak</div>
                                    <div class="p-2.5 rounded-lg" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">✓ Presenter Interaktif</div>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2.5">
                                <a href="{{ route('gtk2026') }}" class="zn-btn zn-btn-dark flex-1">
                                    Pelajari Karya GTK 2026 →
                                </a>
                                <a href="{{ route('services') }}" class="zn-btn zn-btn-outline">
                                    Jasa Aplikasi
                                </a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>
        @endif

        <!-- GLOBAL COMMAND-STYLE SEARCH -->
        <div class="py-8 px-4 sm:px-6" style="background-color: var(--zn-bg); border-bottom: 1px solid var(--zn-border);">
            <div class="max-w-3xl mx-auto">
                <form action="{{ url('/') }}" method="GET"
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 p-2 rounded-xl"
                    style="background-color: var(--zn-surface); border: 1px solid var(--zn-border-strong); box-shadow: var(--zn-shadow-sm);">
                    <label for="portfolio-search" class="sr-only">Cari portfolio dan artikel</label>
                    <div class="flex items-center gap-2.5 flex-1 px-3 py-1.5">
                        <i class="bi bi-search text-sm" style="color: var(--zn-subtle);" aria-hidden="true"></i>
                        <input id="portfolio-search" type="search" name="search" maxlength="255" value="{{ $search ?? '' }}"
                            placeholder="Cari portofolio, materi Informatika, atau artikel..."
                            class="w-full bg-transparent text-sm sm:text-base focus:outline-none"
                            style="color: var(--zn-text);">
                    </div>
                    <button type="submit" class="zn-btn zn-btn-primary px-5 py-2.5 text-xs sm:text-sm zn-font-mono">
                        SEARCH
                    </button>
                </form>

                @error('search')
                    <p class="mt-3 text-sm font-semibold text-red-500" role="alert">{{ $message }}</p>
                @enderror

                @if($search !== null && $search !== '')
                    <div class="mt-4 zn-font-mono text-xs sm:text-sm text-center" style="color: var(--zn-muted);">
                        SHOWING RESULTS FOR:
                        <span class="px-2 py-1 rounded font-semibold" style="background-color: var(--zn-accent-soft); color: var(--zn-accent);">{{ $search }}</span>
                        <a href="{{ url('/') }}" class="ml-3 underline underline-offset-4" style="color: var(--zn-text);">
                            CLEAR SEARCH [X]
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- PORTFOLIO & INOVASI DIGITAL -->
        <section class="py-16 md:py-20" style="background-color: var(--zn-bg); border-bottom: 1px solid var(--zn-border);" id="portfolio">
            <div class="sales-shell">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <p class="sales-eyebrow mb-1">SELECTED WORKS // 03</p>
                        <h2 class="text-2xl sm:text-4xl font-bold tracking-tight m-0" style="color: var(--zn-text);">
                            Karya &amp; Ekosistem Teknologi Pendidikan
                        </h2>
                    </div>
                    <p class="text-sm max-w-md m-0" style="color: var(--zn-muted);">
                        Kumpulan aplikasi, sistem manajemen sekolah (SASTI), kasir UMKM, dan platform digital yang dibangun untuk menjawab tantangan operasional nyata.
                    </p>
                </div>

                @if($portfolios->isEmpty())
                    <div class="zn-card p-12 text-center zn-font-mono font-bold text-lg" style="color: var(--zn-muted);">
                        AWAITING DEPLOYMENT...
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($portfolios as $project)
                            <article class="zn-card zn-card-hover overflow-hidden flex flex-col group">
                                <div class="h-48 relative overflow-hidden" style="background-color: var(--zn-surface-subtle); border-bottom: 1px solid var(--zn-border);">
                                    @if($project->image)
                                        <x-storage-image :path="$project->image" loading="lazy" alt="{{ $project->title }}"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300" />
                                    @else
                                        <div class="w-full h-full flex items-center justify-center zn-tech-grid">
                                            <i class="bi bi-window-stack text-4xl" style="color: var(--zn-subtle);"></i>
                                        </div>
                                    @endif
                                    @if($project->date)
                                        <div class="absolute top-3 right-3 zn-font-mono text-[11px] font-semibold px-2.5 py-1 rounded-md" style="background: rgba(15, 23, 42, 0.85); color: #f8fafc;">
                                            {{ \Carbon\Carbon::parse($project->date)->format('M Y') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-bold tracking-tight mb-2" style="color: var(--zn-text);">
                                            {{ $project->title }}
                                        </h3>
                                        <p class="text-xs sm:text-sm leading-relaxed line-clamp-3 m-0" style="color: var(--zn-muted);">
                                            {{ Str::limit(strip_tags($project->description), 150) }}
                                        </p>
                                    </div>
                                    @if($project->slug)
                                        <div class="pt-4 flex items-center justify-between" style="border-top: 1px solid var(--zn-border);">
                                            <span class="zn-font-mono text-[11px]" style="color: var(--zn-subtle);">CASE STUDY</span>
                                            <a href="{{ route('portfolio.show', $project->slug) }}"
                                                class="text-xs font-semibold inline-flex items-center gap-1 no-underline"
                                                style="color: var(--zn-accent);">
                                                Lihat Detail <span aria-hidden="true">→</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- BLOG SECTION: Clean Engineering Editorial -->
        <section class="scroll-mt-24 py-16 md:py-20" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);" id="blog">
            <div class="sales-shell">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <p class="sales-eyebrow mb-1">ENGINEERING NOTES // 04</p>
                        <h2 class="text-2xl sm:text-4xl font-bold tracking-tight m-0" style="color: var(--zn-text);">
                            Artikel &amp; Catatan Teknologi
                        </h2>
                    </div>
                    <p class="zn-font-mono text-xs m-0" style="color: var(--zn-subtle);">
                        Materi Informatika · Tips Pemrograman · Dokumentasi Praktik Baik
                    </p>
                </div>

                @if($blogPosts->isEmpty())
                    @php $noLogsFound = 'NO LOGS FOUND.'; @endphp
                    <div class="zn-card p-12 text-center zn-font-mono font-bold text-lg" style="color: var(--zn-muted);">
                        {{ $noLogsFound }}
                    </div>
                @else
                    <div class="space-y-5 max-w-5xl mx-auto">
                        @foreach($blogPosts as $post)
                            <article class="zn-card zn-card-hover overflow-hidden flex flex-col md:flex-row group">
                                @if($post->image)
                                    <div class="md:w-72 lg:w-80 h-48 md:h-auto overflow-hidden relative shrink-0" style="background-color: var(--zn-surface-subtle); border-bottom: 1px solid var(--zn-border);">
                                        <x-storage-image :path="$post->image" loading="lazy" alt="{{ $post->title }}"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300" />
                                    </div>
                                @else
                                    <div class="md:w-64 h-40 md:h-auto zn-tech-grid flex items-center justify-center shrink-0" style="background-color: var(--zn-surface-subtle); border-bottom: 1px solid var(--zn-border);">
                                        <i class="bi bi-journal-code text-4xl" style="color: var(--zn-subtle);"></i>
                                    </div>
                                @endif

                                <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2 mb-3 text-xs zn-font-mono">
                                            <span class="px-2.5 py-0.5 rounded font-semibold" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                                {{ $post->category ? $post->category->name : 'Uncategorized' }}
                                            </span>
                                            <span style="color: var(--zn-subtle);">•</span>
                                            <span style="color: var(--zn-muted);">
                                                {{ ($post->published_at ?? $post->created_at)->format('d F Y') }}
                                            </span>
                                            <span style="color: var(--zn-subtle);">•</span>
                                            <span style="color: var(--zn-muted);">
                                                <i class="bi bi-eye me-1"></i>{{ number_format($post->views) }} views
                                            </span>
                                        </div>

                                        <h3 class="text-lg sm:text-xl font-bold tracking-tight mb-2">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="no-underline transition" style="color: var(--zn-text);">
                                                {{ $post->title }}
                                            </a>
                                        </h3>

                                        <p class="text-xs sm:text-sm line-clamp-2 md:line-clamp-3 leading-relaxed m-0" style="color: var(--zn-muted);">
                                            {{ Str::limit(strip_tags($post->content), 180) }}
                                        </p>
                                    </div>

                                    <div class="pt-4 flex items-center justify-between" style="border-top: 1px solid var(--zn-border);">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-xs font-semibold zn-font-mono inline-flex items-center gap-1.5 no-underline" style="color: var(--zn-accent);">
                                            BACA ARTIKEL <span aria-hidden="true">→</span>
                                        </a>
                                        @if($post->published_at)
                                            <span class="zn-font-mono text-xs" style="color: var(--zn-subtle);">
                                                {{ $post->published_at->format('F Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if($blogPosts->total() > 0)
                    <div class="mt-10 space-y-4">
                        <p class="text-center text-xs sm:text-sm zn-font-mono" style="color: var(--zn-muted);">
                            @if($blogPosts->count() > 0)
                                @php $pageSummary = "Menampilkan {$blogPosts->firstItem()}–{$blogPosts->lastItem()} dari {$blogPosts->total()} artikel"; @endphp
                                {{ $pageSummary }}
                            @else
                                {{ $blogPosts->total() }} artikel tersedia. Pilih halaman lain.
                            @endif
                        </p>
                        {{ $blogPosts->onEachSide(1)->links('pagination.databanks') }}
                    </div>
                @endif
            </div>
        </section>

        <x-sales-contact source="home" />
    </main>

    <!-- FOOTER -->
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
                    <a href="{{ route('pembelajaran.index') }}" class="text-slate-300 hover:text-white no-underline">Portal Pembelajaran</a>
                    <a href="{{ route('pembelajaran.plb.index') }}" class="text-slate-300 hover:text-white no-underline">Bab 6 PLB</a>
                    <a href="{{ route('pembelajaran.asesmen') }}" class="text-slate-300 hover:text-white no-underline">Asesmen Python</a>
                    <a href="{{ route('gtk2026') }}" class="text-slate-300 hover:text-white no-underline">GTK 2026</a>
                    <a href="{{ route('profil') }}" class="text-slate-300 hover:text-white no-underline">Profil &amp; CV</a>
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
                            title="{{ $link->name }}">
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