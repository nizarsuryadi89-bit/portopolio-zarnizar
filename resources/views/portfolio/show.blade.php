<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-marketing-head
        :title="$portfolio->title.' | Zarnizar'"
        :description="Str::limit(preg_replace('/\s+/', ' ', strip_tags($portfolio->description)), 160)"
        :canonical="url()->current()"
        :settings="$settings"
        :image="$portfolio->image ? url(Storage::url($portfolio->image)) : null"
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
        /* CKEditor Content Styling (Light & Dark aware, matching Blog) */
        .ck-content {
            font-size: 1.03125rem;
            line-height: 1.85;
            color: var(--zn-text);
            text-align: left;
        }

        @media (min-width: 768px) {
            .ck-content {
                font-size: 1.0625rem;
                text-align: justify;
                text-justify: inter-word;
            }
        }

        .ck-content::after {
            content: "";
            display: table;
            clear: both;
        }

        .ck-content p {
            margin-bottom: 1.35rem;
            color: var(--zn-muted);
        }

        .ck-content strong,
        .ck-content b {
            font-weight: 700;
            color: var(--zn-text);
        }

        .ck-content a {
            font-weight: 600;
            color: var(--zn-accent);
            text-decoration: underline;
            text-underline-offset: 4px;
            transition: opacity 0.15s ease;
        }

        .ck-content a:hover {
            opacity: 0.8;
        }

        .ck-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .ck-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .ck-content li {
            margin-bottom: 0.55rem;
            color: var(--zn-muted);
        }

        .ck-content li::marker {
            color: var(--zn-accent);
        }

        .ck-content figure.image {
            margin: 2rem auto;
            display: table;
            text-align: center;
            max-width: 100%;
        }

        .ck-content figure.image.image_resized {
            max-width: 100%;
            display: block;
            box-sizing: border-box;
        }

        .ck-content figure.image img,
        .ck-content .image-inline img,
        .ck-content > img,
        .ck-content p > img {
            max-width: 100%;
            height: auto;
            border: 1px solid var(--zn-border);
            border-radius: 12px;
            box-shadow: var(--zn-shadow-sm);
            display: block;
            margin: 0 auto;
        }

        .ck-content figure.image figcaption {
            margin-top: 0.7rem;
            font-size: 0.82rem;
            color: var(--zn-subtle);
            font-style: italic;
            text-align: center;
        }

        @media (min-width: 768px) {
            .ck-content figure.image.image-style-side,
            .ck-content figure.image.image-style-align-right,
            .ck-content figure.image.image-style-block-align-right {
                float: right;
                margin: 0.5rem 0 1.5rem 1.75rem;
                max-width: 48%;
            }

            .ck-content figure.image.image-style-align-left,
            .ck-content figure.image.image-style-block-align-left {
                float: left;
                margin: 0.5rem 1.75rem 1.5rem 0;
                max-width: 48%;
            }
        }

        @media (max-width: 767px) {
            .ck-content figure.image.image-style-side,
            .ck-content figure.image.image-style-align-right,
            .ck-content figure.image.image-style-align-left {
                float: none !important;
                margin: 1.5rem auto !important;
                max-width: 100% !important;
            }
        }

        .ck-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-top: 2.25rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--zn-border);
            padding-bottom: 0.5rem;
            color: var(--zn-text);
            text-align: left;
        }

        .ck-content h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-top: 1.85rem;
            margin-bottom: 0.75rem;
            color: var(--zn-text);
            text-align: left;
        }

        .ck-content h4 {
            font-size: 1.05rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.65rem;
            color: var(--zn-accent);
            text-align: left;
        }

        .ck-content blockquote {
            border-left: 3px solid var(--zn-accent);
            background-color: var(--zn-surface-subtle);
            border-top: 1px solid var(--zn-border);
            border-right: 1px solid var(--zn-border);
            border-bottom: 1px solid var(--zn-border);
            border-radius: 0 12px 12px 0;
            padding: 1.15rem 1.35rem;
            margin: 1.75rem 0;
            font-style: italic;
            color: var(--zn-text);
        }
    </style>
</head>

<body class="zn-body zn-page antialiased flex flex-col min-h-screen">

    <a href="#main-content" class="sales-skip-link">Langsung ke detail proyek</a>
    <x-sales-navigation />

    <main id="main-content" class="flex-1">
        <!-- HEADER BAND: Precision Technical Grid -->
        <header class="zn-tech-grid py-10 lg:py-14" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);">
            <div class="max-w-4xl mx-auto px-4 sm:px-6">

                <!-- Breadcrumb & Back Link -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                    <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm zn-font-mono">
                        <a href="{{ route('site.home') }}" class="no-underline" style="color: var(--zn-muted);">Beranda</a>
                        <span style="color: var(--zn-subtle);">/</span>
                        <a href="{{ route('site.home') }}#portfolio" class="no-underline" style="color: var(--zn-muted);">Karya Inovasi</a>
                        <span style="color: var(--zn-subtle);">/</span>
                        <span class="font-semibold" style="color: var(--zn-text);">Detail Proyek</span>
                    </nav>

                    <a href="{{ route('site.home') }}#portfolio" class="zn-btn zn-btn-outline !py-1.5 !px-3.5 text-xs">
                        <i class="bi bi-arrow-left"></i>
                        <span>Semua Karya</span>
                    </a>
                </div>

                <!-- Badges -->
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="zn-pill">
                        <i class="bi bi-layers-fill text-[11px]" aria-hidden="true"></i>
                        CASE STUDY // PROJECT LOG
                    </span>
                    @if($portfolio->date)
                        <span class="zn-pill-neutral">
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                            {{ \Carbon\Carbon::parse($portfolio->date)->format('F Y') }}
                        </span>
                    @endif
                </div>

                <!-- Title -->
                <h1 class="text-2xl sm:text-4xl lg:text-[2.65rem] font-extrabold tracking-tight leading-[1.15] mb-6" style="color: var(--zn-text);">
                    {{ $portfolio->title }}
                </h1>

                @if($portfolio->url)
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ $portfolio->url }}" target="_blank" rel="noopener noreferrer" class="zn-btn zn-btn-primary">
                            <span>Buka Aplikasi / Demo</span>
                            <i class="bi bi-box-arrow-up-right text-xs"></i>
                        </a>
                        <a href="{{ route('profil') }}" class="zn-btn zn-btn-outline">
                            <i class="bi bi-person"></i>
                            <span>Profil Pengembang</span>
                        </a>
                    </div>
                @endif
            </div>
        </header>

        <!-- BODY CONTENT -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 lg:py-12 space-y-6">
            @if($portfolio->image)
                <figure class="zn-card p-2 sm:p-3 overflow-hidden m-0">
                    <x-storage-image
                        :path="$portfolio->image"
                        alt="{{ $portfolio->title }}"
                        class="w-full h-auto object-cover max-h-[560px] rounded-xl"
                    />
                </figure>
            @endif

            <article class="zn-card p-6 sm:p-9 md:p-11">
                <p class="sales-eyebrow mb-2">PROJECT_DETAILS</p>
                <div class="ck-content">
                    {!! $portfolio->description !!}
                </div>
            </article>
        </div>

        <x-sales-contact source="portfolio" />
    </main>

    <!-- FOOTER (identik dengan Beranda, Artikel & Profil) -->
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
                            title="{{ $link->platform ?? $link->name ?? 'Social' }}">
                            <i class="{{ $link->icon ?? 'bi bi-link-45deg' }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
