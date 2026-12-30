<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-marketing-head
        :title="$post->title.' | Zarnizar'"
        :description="Str::limit(preg_replace('/\s+/', ' ', strip_tags($post->content)), 160)"
        :canonical="url()->current()"
        :settings="$settings"
        :image="$post->image ? url(Storage::url($post->image)) : null"
    />

    @php
        $publishedAt = \Carbon\Carbon::parse($post->published_at ?? $post->created_at);
        $wordCount = str_word_count(strip_tags($post->content));
        $readingTime = max(1, (int) ceil($wordCount / 200));
        $shareUrl = url()->current();
        $shareText = rawurlencode($post->title.' — '.$shareUrl);
        $userReaction = session()->get('post_reaction_'.$post->id);
        $articleJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => Str::limit(preg_replace('/\s+/', ' ', strip_tags($post->content)), 160),
            'datePublished' => $publishedAt->toIso8601String(),
            'dateModified' => \Carbon\Carbon::parse($post->updated_at ?? $publishedAt)->toIso8601String(),
            'inLanguage' => 'id-ID',
            'mainEntityOfPage' => url()->current(),
            'author' => [
                '@type' => 'Person',
                'name' => $profile->name ?? 'Nizar Suryadi, S.T.',
                'url' => route('profil'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Zarnizar',
                'url' => route('site.home'),
            ],
        ];
        if ($post->image) {
            $articleJsonLd['image'] = url(Storage::url($post->image));
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($articleJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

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

    <!-- Styles / Scripts (Precision Modern Tech Design System) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        /* Editorial Reading Typography — Light & Dark Mode Native */
        .zn-article-content {
            font-size: 1.03125rem;
            line-height: 1.85;
            color: var(--zn-text);
            word-break: break-word;
            text-align: left;
        }

        @media (min-width: 768px) {
            .zn-article-content {
                font-size: 1.09375rem;
                line-height: 1.9;
                text-align: justify;
                text-justify: inter-word;
            }
        }

        .zn-article-content::after {
            content: "";
            display: table;
            clear: both;
        }

        .zn-article-content p,
        .zn-article-content div:not(.image):not(.raw-html-embed),
        .zn-article-content li {
            margin-bottom: 1.35rem;
            color: var(--zn-muted);
        }

        .zn-article-content strong,
        .zn-article-content b {
            font-weight: 700;
            color: var(--zn-text);
        }

        .zn-article-content a {
            color: var(--zn-accent);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 4px;
            transition: opacity 0.15s ease;
        }

        .zn-article-content a:hover {
            opacity: 0.8;
        }

        .zn-article-content h1,
        .zn-article-content h2,
        .zn-article-content h3,
        .zn-article-content h4,
        .zn-article-content h5,
        .zn-article-content h6 {
            text-align: left;
            color: var(--zn-text);
            letter-spacing: -0.02em;
        }

        .zn-article-content h2 {
            font-size: 1.45rem;
            font-weight: 700;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.55rem;
            border-bottom: 1px solid var(--zn-border);
            line-height: 1.35;
        }

        @media (min-width: 768px) {
            .zn-article-content h2 {
                font-size: 1.65rem;
            }
        }

        .zn-article-content h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 0.85rem;
            line-height: 1.4;
        }

        @media (min-width: 768px) {
            .zn-article-content h3 {
                font-size: 1.35rem;
            }
        }

        .zn-article-content h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--zn-accent);
            margin-top: 1.5rem;
            margin-bottom: 0.65rem;
        }

        .zn-article-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .zn-article-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .zn-article-content li {
            margin-bottom: 0.55rem;
            line-height: 1.75;
        }

        .zn-article-content li::marker {
            color: var(--zn-accent);
        }

        .zn-article-content blockquote {
            text-align: left;
            border-left: 3px solid var(--zn-accent);
            background-color: var(--zn-surface-subtle);
            border-top: 1px solid var(--zn-border);
            border-right: 1px solid var(--zn-border);
            border-bottom: 1px solid var(--zn-border);
            border-radius: 0 12px 12px 0;
            padding: 1.15rem 1.35rem;
            margin: 1.85rem 0;
            font-style: italic;
            color: var(--zn-text);
        }

        .zn-article-content blockquote p:last-child {
            margin-bottom: 0;
        }

        .zn-article-content hr {
            border: 0;
            border-top: 1px solid var(--zn-border);
            margin: 2.25rem 0;
        }

        .zn-article-content pre {
            background-color: #0b1120;
            color: #e2e8f0;
            padding: 1.25rem 1.35rem;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            margin: 1.75rem 0;
            overflow-x: auto;
            font-family: var(--zn-font-mono);
            font-size: 0.875rem;
            line-height: 1.65;
        }

        .zn-article-content code {
            font-family: var(--zn-font-mono);
            background-color: var(--zn-surface-subtle);
            border: 1px solid var(--zn-border);
            color: var(--zn-text);
            padding: 0.15rem 0.42rem;
            font-size: 0.86em;
            border-radius: 6px;
        }

        .zn-article-content pre code {
            background-color: transparent;
            border: none;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }

        .zn-article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.75rem 0;
            font-size: 0.92rem;
            display: block;
            overflow-x: auto;
        }

        .zn-article-content th,
        .zn-article-content td {
            border: 1px solid var(--zn-border);
            padding: 0.65rem 0.85rem;
            text-align: left;
            color: var(--zn-muted);
        }

        .zn-article-content th {
            background-color: var(--zn-surface-subtle);
            color: var(--zn-text);
            font-weight: 700;
        }

        /* Responsive CKEditor Images */
        .zn-article-content figure.image {
            margin: 2rem auto;
            max-width: 100%;
            display: table;
            text-align: center;
        }

        .zn-article-content figure.image img,
        .zn-article-content img {
            max-width: 100%;
            height: auto;
            border: 1px solid var(--zn-border);
            border-radius: 12px;
            box-shadow: var(--zn-shadow-sm);
            display: block;
            margin: 0 auto;
        }

        .zn-article-content figure.image figcaption {
            margin-top: 0.7rem;
            font-size: 0.82rem;
            color: var(--zn-subtle);
            font-style: italic;
            text-align: center;
        }

        @media (min-width: 768px) {
            .zn-article-content figure.image.image-style-side,
            .zn-article-content figure.image.image-style-align-right {
                float: right;
                margin: 0.5rem 0 1.5rem 1.75rem;
                max-width: 46%;
            }

            .zn-article-content figure.image.image-style-align-left {
                float: left;
                margin: 0.5rem 1.75rem 1.5rem 0;
                max-width: 46%;
            }
        }

        @media (max-width: 767px) {
            .zn-article-content figure.image.image-style-side,
            .zn-article-content figure.image.image-style-align-right,
            .zn-article-content figure.image.image-style-align-left {
                float: none !important;
                margin: 1.5rem auto !important;
                max-width: 100% !important;
            }
        }

        /* Reaction Buttons */
        .zn-react-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.6rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            border: 1px solid var(--zn-border-strong);
            background-color: var(--zn-surface);
            color: var(--zn-text);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .zn-react-btn:hover {
            transform: translateY(-1px);
            border-color: var(--zn-accent);
        }

        .zn-react-btn.is-like-active {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
        }

        .zn-react-btn.is-dislike-active {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .zn-react-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            padding: 0.1rem 0.45rem;
            border-radius: 9999px;
            font-family: var(--zn-font-mono);
            font-size: 0.72rem;
            font-weight: 700;
            background-color: var(--zn-surface-subtle);
            color: var(--zn-text);
            border: 1px solid var(--zn-border);
        }

        .zn-react-btn.is-like-active .zn-react-count {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-color: transparent;
        }

        .zn-react-btn.is-dislike-active .zn-react-count {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-color: transparent;
        }

        /* Lightweight Copy Toast */
        .zn-toast {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            z-index: 80;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.05rem;
            border-radius: 12px;
            background-color: #0f172a;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 14px 32px -12px rgba(0, 0, 0, 0.45);
            font-size: 0.85rem;
            font-weight: 600;
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .zn-toast.is-visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>

<body class="zn-body zn-page antialiased flex flex-col min-h-screen">

    <a href="#main-content" class="sales-skip-link">Langsung ke artikel</a>
    <x-sales-navigation />

    <main id="main-content" class="flex-1">
        <!-- EDITORIAL HEADER BAND (Precision Technical Grid, matching Homepage Hero) -->
        <header class="zn-tech-grid py-10 lg:py-14" style="background-color: var(--zn-surface); border-bottom: 1px solid var(--zn-border);">
            <div class="max-w-4xl mx-auto px-4 sm:px-6">

                <!-- Breadcrumb & Compact Quick Actions -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
                    <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm zn-font-mono">
                        <a href="{{ route('site.home') }}" class="no-underline transition" style="color: var(--zn-muted);">Beranda</a>
                        <span style="color: var(--zn-subtle);">/</span>
                        <a href="{{ route('site.home') }}#blog" class="no-underline transition" style="color: var(--zn-muted);">Artikel</a>
                        @if($post->category)
                            <span style="color: var(--zn-subtle);">/</span>
                            <span class="font-semibold" style="color: var(--zn-text);">{{ $post->category->name }}</span>
                        @endif
                    </nav>

                    <div class="flex items-center gap-2">
                        @if($prevPost)
                            <a href="{{ route('blog.show', $prevPost->slug) }}" class="zn-btn zn-btn-outline !py-1.5 !px-3 text-xs" title="{{ $prevPost->title }}">
                                <i class="bi bi-chevron-left"></i>
                                <span class="hidden sm:inline">Sebelumnya</span>
                            </a>
                        @endif

                        <a href="{{ route('site.home') }}#blog" class="zn-btn zn-btn-outline !py-1.5 !px-3 text-xs">
                            <i class="bi bi-arrow-left"></i>
                            <span>Semua Artikel</span>
                        </a>

                        @if($nextPost)
                            <a href="{{ route('blog.show', $nextPost->slug) }}" class="zn-btn zn-btn-primary !py-1.5 !px-3 text-xs" title="{{ $nextPost->title }}">
                                <span class="hidden sm:inline">Selanjutnya</span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Metadata Pills -->
                <div class="flex flex-wrap items-center gap-2 mb-5">
                    @if($post->category)
                        <span class="zn-pill">
                            <i class="bi bi-tag-fill text-[11px]" aria-hidden="true"></i>
                            {{ strtoupper($post->category->name) }}
                        </span>
                    @endif
                    <span class="zn-pill-neutral">
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        {{ $publishedAt->translatedFormat('d F Y') }}
                    </span>
                    <span class="zn-pill-neutral">
                        <i class="bi bi-clock" aria-hidden="true"></i>
                        ~{{ $readingTime }} mnt baca
                    </span>
                    <span class="zn-pill-neutral">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        {{ number_format($post->views) }} views
                    </span>
                    <span class="zn-pill-neutral">
                        <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                        <span id="header-likes-count">{{ number_format($post->likes) }}</span> suka
                    </span>
                </div>

                <!-- Main Title -->
                <h1 class="text-2xl sm:text-4xl lg:text-[2.65rem] font-extrabold tracking-tight leading-[1.15] mb-6" style="color: var(--zn-text);">
                    {{ $post->title }}
                </h1>

                <!-- Author & Share Action Bar -->
                <div class="p-4 rounded-xl flex flex-wrap items-center justify-between gap-4" style="background-color: var(--zn-surface-subtle); border: 1px solid var(--zn-border);">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold text-sm zn-font-mono shrink-0" style="background-color: var(--zn-accent); color: #ffffff;">
                            NS
                        </div>
                        <div>
                            <div class="font-bold text-sm sm:text-base leading-tight" style="color: var(--zn-text);">
                                {{ $profile->name ?? 'Nizar Suryadi, S.T.' }}
                            </div>
                            <div class="text-xs sm:text-sm" style="color: var(--zn-muted);">
                                Pendidik &bull; Praktisi Teknologi Digital
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" rel="noopener noreferrer"
                            class="zn-btn !py-2 !px-3.5 text-xs"
                            style="background-color: #16a34a; border: 1px solid #16a34a; color: #ffffff;">
                            <i class="bi bi-whatsapp"></i>
                            <span>Bagikan</span>
                        </a>
                        <button type="button" onclick="copyCurrentUrl()" class="zn-btn zn-btn-outline !py-2 !px-3.5 text-xs">
                            <i class="bi bi-link-45deg text-sm"></i>
                            <span id="copy-btn-text">Salin Link</span>
                        </button>
                    </div>
                </div>

            </div>
        </header>

        <!-- ARTICLE READING CONTAINER -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 lg:py-12 space-y-6">

            <!-- Featured Image -->
            @if($post->image)
                <figure class="zn-card p-2 sm:p-3 overflow-hidden m-0">
                    <x-storage-image
                        :path="$post->image"
                        alt="{{ $post->title }}"
                        class="w-full rounded-xl object-cover max-h-[540px]"
                    />
                </figure>
            @endif

            <!-- Main Article Body -->
            <article class="zn-card p-6 sm:p-9 md:p-11">
                <div class="zn-article-content">
                    {!! $post->content_with_auto_links !!}
                </div>

                @if($post->tags && count($post->tags) > 0)
                    <div class="pt-6 mt-8 flex flex-wrap items-center gap-2" style="border-top: 1px solid var(--zn-border);">
                        <span class="zn-font-mono text-xs font-semibold mr-1" style="color: var(--zn-subtle);">
                            <i class="bi bi-tags-fill mr-1"></i>TOPIK TERKAIT:
                        </span>
                        @foreach($post->tags as $tag)
                            <span class="zn-pill-neutral">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
            </article>

            <!-- Reader Reaction Card (Like / Dislike AJAX) -->
            <section class="zn-card p-6 sm:p-7" aria-label="Tanggapan pembaca">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div>
                        <p class="sales-eyebrow mb-1">FEEDBACK // TANGGAPAN PEMBACA</p>
                        <h2 class="text-lg font-bold tracking-tight mb-1" style="color: var(--zn-text);">
                            Apakah artikel ini bermanfaat?
                        </h2>
                        <p class="text-xs sm:text-sm m-0" style="color: var(--zn-muted);">
                            Beri apresiasi atau tanggapan Anda untuk membantu penulis menyajikan catatan yang lebih baik.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0" id="reaction-container">
                        <form method="POST" action="{{ route('blog.react', $post->slug) }}" class="inline reaction-form" data-type="like">
                            @csrf
                            <input type="hidden" name="type" value="like">
                            <button type="submit"
                                id="btn-like"
                                class="zn-react-btn {{ $userReaction === 'like' ? 'is-like-active' : '' }}"
                                title="Bermanfaat / Suka artikel ini">
                                <i class="bi {{ $userReaction === 'like' ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }}"></i>
                                <span>Bermanfaat</span>
                                <span class="zn-react-count" id="like-count">{{ number_format($post->likes) }}</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('blog.react', $post->slug) }}" class="inline reaction-form" data-type="dislike">
                            @csrf
                            <input type="hidden" name="type" value="dislike">
                            <button type="submit"
                                id="btn-dislike"
                                class="zn-react-btn {{ $userReaction === 'dislike' ? 'is-dislike-active' : '' }}"
                                title="Kurang bermanfaat">
                                <i class="bi {{ $userReaction === 'dislike' ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down' }}"></i>
                                <span>Kurang</span>
                                <span class="zn-react-count" id="dislike-count">{{ number_format($post->dislikes) }}</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div id="reaction-feedback" class="text-xs font-semibold zn-font-mono mt-3" style="display: none; color: #16a34a;"></div>
            </section>

            <!-- Share Knowledge Card -->
            <section class="zn-card p-6 sm:p-7" style="background-color: var(--zn-surface-subtle);">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="zn-font-mono text-[11px] font-semibold uppercase tracking-wider mb-1" style="color: var(--zn-subtle);">
                            BERBAGI PENGETAHUAN
                        </p>
                        <h2 class="text-lg font-bold tracking-tight mb-1" style="color: var(--zn-text);">
                            Bermanfaat? Bagikan Catatan Ini
                        </h2>
                        <p class="text-xs sm:text-sm m-0" style="color: var(--zn-muted);">
                            Bantu rekan guru, siswa, atau pegiat pendidikan menemukan referensi ini.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="https://api.whatsapp.com/send?text={{ $shareText }}" target="_blank" rel="noopener noreferrer"
                            class="zn-btn !py-2.5 !px-4 text-xs sm:text-sm"
                            style="background-color: #16a34a; border: 1px solid #16a34a; color: #ffffff;">
                            <i class="bi bi-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                        <button type="button" onclick="copyCurrentUrl()" class="zn-btn zn-btn-outline !py-2.5 !px-4 text-xs sm:text-sm">
                            <i class="bi bi-link-45deg"></i>
                            <span>Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Author Profile Card -->
            <section class="zn-card p-6 sm:p-7">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-bold text-xl zn-font-mono shrink-0" style="background-color: var(--zn-accent); color: #ffffff;">
                        NS
                    </div>
                    <div class="flex-1">
                        <p class="sales-eyebrow mb-1">GURU PENGAMPU &bull; PENULIS</p>
                        <h2 class="text-lg font-bold tracking-tight mb-1.5" style="color: var(--zn-text);">
                            {{ $profile->name ?? 'Nizar Suryadi, S.T.' }}
                        </h2>
                        <p class="text-xs sm:text-sm leading-relaxed mb-4" style="color: var(--zn-muted);">
                            Guru Informatika di <strong style="color: var(--zn-text);">SMA Negeri 4 Tasikmalaya</strong>. Pengembang platform <em>Zarnizar Learning</em>, inisiator <em>SASTI</em>, dan peserta <strong style="color: var(--zn-text);">Apresiasi GTK 2026 Kategori Dedikatif</strong>.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('profil') }}" class="zn-btn zn-btn-outline !py-2 !px-3.5 text-xs">
                                <i class="bi bi-person"></i>
                                <span>Profil Lengkap</span>
                            </a>
                            <a href="{{ route('pembelajaran.index') }}" class="zn-btn zn-btn-primary !py-2 !px-3.5 text-xs">
                                <i class="bi bi-mortarboard"></i>
                                <span>Portal Pembelajaran</span>
                            </a>
                            <a href="{{ route('gtk2026') }}" class="zn-btn zn-btn-outline !py-2 !px-3.5 text-xs">
                                <i class="bi bi-award"></i>
                                <span>Karya GTK 2026</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Previous & Next Article Navigation -->
            <nav class="grid grid-cols-1 md:grid-cols-2 gap-4" aria-label="Navigasi artikel sebelumnya dan berikutnya">
                @if($prevPost)
                    <a href="{{ route('blog.show', $prevPost->slug) }}" class="zn-card zn-card-hover p-5 no-underline flex flex-col justify-between gap-2">
                        <div class="zn-font-mono text-xs font-semibold flex items-center gap-1.5" style="color: var(--zn-accent);">
                            <i class="bi bi-arrow-left"></i>
                            <span>Artikel Sebelumnya</span>
                        </div>
                        <div class="font-bold text-sm sm:text-base line-clamp-2" style="color: var(--zn-text);">
                            {{ $prevPost->title }}
                        </div>
                        <div class="zn-font-mono text-xs" style="color: var(--zn-subtle);">
                            <i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($prevPost->published_at ?? $prevPost->created_at)->translatedFormat('d M Y') }}
                        </div>
                    </a>
                @else
                    <div class="zn-card p-5 opacity-70" style="background-color: var(--zn-surface-subtle);">
                        <div class="zn-font-mono text-xs font-semibold mb-1.5" style="color: var(--zn-subtle);">
                            <i class="bi bi-arrow-left mr-1"></i>Artikel Sebelumnya
                        </div>
                        <div class="text-xs sm:text-sm" style="color: var(--zn-muted);">
                            Ini adalah artikel terawal dalam arsip.
                        </div>
                    </div>
                @endif

                @if($nextPost)
                    <a href="{{ route('blog.show', $nextPost->slug) }}" class="zn-card zn-card-hover p-5 no-underline flex flex-col justify-between gap-2 md:text-right">
                        <div class="zn-font-mono text-xs font-semibold flex items-center md:justify-end gap-1.5" style="color: var(--zn-accent);">
                            <span>Artikel Berikutnya</span>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                        <div class="font-bold text-sm sm:text-base line-clamp-2" style="color: var(--zn-text);">
                            {{ $nextPost->title }}
                        </div>
                        <div class="zn-font-mono text-xs" style="color: var(--zn-subtle);">
                            <i class="bi bi-calendar3 mr-1"></i>{{ \Carbon\Carbon::parse($nextPost->published_at ?? $nextPost->created_at)->translatedFormat('d M Y') }}
                        </div>
                    </a>
                @else
                    <div class="zn-card p-5 md:text-right opacity-70" style="background-color: var(--zn-surface-subtle);">
                        <div class="zn-font-mono text-xs font-semibold mb-1.5" style="color: var(--zn-subtle);">
                            Artikel Berikutnya<i class="bi bi-arrow-right ml-1"></i>
                        </div>
                        <div class="text-xs sm:text-sm" style="color: var(--zn-muted);">
                            Ini adalah artikel terbaru saat ini.
                        </div>
                    </div>
                @endif
            </nav>

            <!-- Related Articles Recommendations -->
            @if(isset($relatedPosts) && $relatedPosts->count() > 0)
                <section class="pt-4">
                    <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
                        <div>
                            <p class="sales-eyebrow mb-1">REKOMENDASI // LANJUT BACA</p>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight m-0" style="color: var(--zn-text);">
                                Artikel &amp; Catatan Terkait
                            </h2>
                        </div>
                        <a href="{{ route('site.home') }}#blog" class="zn-font-mono text-xs font-semibold no-underline inline-flex items-center gap-1" style="color: var(--zn-accent);">
                            Lihat Semua <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($relatedPosts as $rel)
                            <a href="{{ route('blog.show', $rel->slug) }}" class="zn-card zn-card-hover p-5 no-underline flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3 zn-font-mono text-[11px]">
                                        @if($rel->category)
                                            <span class="px-2 py-0.5 rounded font-semibold" style="background-color: var(--zn-accent-soft); color: var(--zn-accent); border: 1px solid var(--zn-accent-border);">
                                                {{ $rel->category->name }}
                                            </span>
                                        @endif
                                        <span style="color: var(--zn-subtle);">
                                            {{ \Carbon\Carbon::parse($rel->published_at ?? $rel->created_at)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-sm sm:text-base font-bold leading-snug mb-2 line-clamp-2" style="color: var(--zn-text);">
                                        {{ $rel->title }}
                                    </h3>
                                    <p class="text-xs leading-relaxed line-clamp-2 m-0" style="color: var(--zn-muted);">
                                        {{ Str::limit(strip_tags($rel->content), 95) }}
                                    </p>
                                </div>
                                <div class="pt-3 zn-font-mono text-xs font-semibold" style="border-top: 1px solid var(--zn-border); color: var(--zn-accent);">
                                    Baca Catatan →
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>
    </main>

    <!-- FOOTER (identik dengan Beranda) -->
    <footer class="py-12 mt-8" style="background-color: #090d16; color: #f8fafc; border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="sales-shell">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="zn-brand-emblem">Z/</span>
                        <span class="text-lg font-bold tracking-tight">{{ $profile->name ?? 'Nizar Suryadi, S.T.' }}</span>
                    </div>
                    <p class="text-xs text-slate-400 m-0">
                        Guru Informatika SMAN 4 Tasikmalaya · Publikasi Artikel, Dokumentasi Karya &amp; Ruang Belajar Digital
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
                    @if(isset($socialLinks))
                        @foreach($socialLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-300 hover:text-white transition"
                                style="border: 1px solid rgba(255,255,255,0.14); background: rgba(255,255,255,0.04);"
                                title="{{ $link->name }}">
                                <i class="{{ $link->icon ?? 'bi bi-link-45deg' }}"></i>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification for Copied Link -->
    <div id="copyToast" class="zn-toast" role="status" aria-live="polite">
        <i class="bi bi-check-circle-fill text-emerald-400"></i>
        <span>Tautan artikel berhasil disalin!</span>
    </div>

    <script>
        var copyToastTimer = null;

        function copyCurrentUrl() {
            navigator.clipboard.writeText(window.location.href).then(function() {
                var toastEl = document.getElementById('copyToast');
                if (toastEl) {
                    toastEl.classList.add('is-visible');
                    clearTimeout(copyToastTimer);
                    copyToastTimer = setTimeout(function() {
                        toastEl.classList.remove('is-visible');
                    }, 2800);
                }
                var btnText = document.getElementById('copy-btn-text');
                if (btnText) {
                    var orig = btnText.innerText;
                    btnText.innerText = 'Tersalin!';
                    setTimeout(function() {
                        btnText.innerText = orig;
                    }, 2000);
                }
            }).catch(function() {
                alert('Tautan disalin: ' + window.location.href);
            });
        }

        // Reaction (Like / Dislike) AJAX handler
        document.querySelectorAll('.reaction-form').forEach(function(form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                var type = this.getAttribute('data-type');
                var url = this.getAttribute('action');
                var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || this.querySelector('input[name="_token"]')?.value;

                var btnLike = document.getElementById('btn-like');
                var btnDislike = document.getElementById('btn-dislike');
                if (btnLike) btnLike.disabled = true;
                if (btnDislike) btnDislike.disabled = true;

                try {
                    var response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ type: type })
                    });

                    if (!response.ok) {
                        throw new Error('Response error');
                    }

                    var data = await response.json();
                    if (data.success) {
                        var likeCount = document.getElementById('like-count');
                        var dislikeCount = document.getElementById('dislike-count');
                        var headerLike = document.getElementById('header-likes-count');

                        if (likeCount) likeCount.textContent = Number(data.likes).toLocaleString('id-ID');
                        if (dislikeCount) dislikeCount.textContent = Number(data.dislikes).toLocaleString('id-ID');
                        if (headerLike) headerLike.textContent = Number(data.likes).toLocaleString('id-ID');

                        var iconLike = btnLike ? btnLike.querySelector('i') : null;
                        var iconDislike = btnDislike ? btnDislike.querySelector('i') : null;

                        if (btnLike) btnLike.classList.toggle('is-like-active', data.userReaction === 'like');
                        if (iconLike) iconLike.className = data.userReaction === 'like' ? 'bi bi-hand-thumbs-up-fill' : 'bi bi-hand-thumbs-up';

                        if (btnDislike) btnDislike.classList.toggle('is-dislike-active', data.userReaction === 'dislike');
                        if (iconDislike) iconDislike.className = data.userReaction === 'dislike' ? 'bi bi-hand-thumbs-down-fill' : 'bi bi-hand-thumbs-down';

                        var feedback = document.getElementById('reaction-feedback');
                        if (feedback) {
                            feedback.style.display = 'block';
                            feedback.textContent = data.userReaction === 'like'
                                ? 'Terima kasih atas apresiasi Anda!'
                                : (data.userReaction === 'dislike' ? 'Terima kasih atas masukannya.' : 'Pilihan Anda telah dibatalkan.');
                            setTimeout(function() { feedback.style.display = 'none'; }, 3000);
                        }
                    }
                } catch (err) {
                    form.submit();
                } finally {
                    if (btnLike) btnLike.disabled = false;
                    if (btnDislike) btnDislike.disabled = false;
                }
            });
        });
    </script>
</body>

</html>
