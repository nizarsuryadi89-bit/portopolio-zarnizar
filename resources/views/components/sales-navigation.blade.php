@php
    $siteLogo = null;
    if (!empty($settings['favicon']) && Storage::disk('public')->exists($settings['favicon'])) {
        $siteLogo = Storage::url($settings['favicon']);
    } elseif (file_exists(public_path('apple-touch-icon.png'))) {
        $siteLogo = asset('apple-touch-icon.png');
    } elseif (file_exists(public_path('pwa-icon-192.png'))) {
        $siteLogo = asset('pwa-icon-192.png');
    }
@endphp

<nav class="sales-nav" aria-label="Navigasi utama">
    <div class="sales-shell sales-nav-inner">
        <a href="{{ route('site.home') }}" class="sales-brand" aria-label="Zarnizar, beranda">
            @if($siteLogo)
                <img src="{{ $siteLogo }}" alt="Logo Zarnizar"
                    class="zn-brand-logo" width="32" height="32">
            @else
                <span class="zn-brand-emblem" aria-hidden="true">Z/</span>
            @endif
            <span class="zn-brand-text">
                <span class="zn-brand-name">zarnizar<span class="sales-brand-dot" aria-hidden="true">.com</span></span>
                <span class="zn-brand-sub">EDTECH &amp; SYSTEMS</span>
            </span>
        </a>

        <div class="sales-desktop-links">
            <a href="{{ route('site.home') }}" @if(request()->routeIs('site.home')) aria-current="page" class="zn-nav-active" @endif>
                Beranda
            </a>
            <a href="{{ route('pembelajaran.index') }}" @if(request()->is('pembelajaran*')) aria-current="page" class="zn-nav-active" @endif>
                Pembelajaran
            </a>
            <a href="{{ route('gtk2026') }}" @if(request()->is('gtk2026*')) aria-current="page" class="zn-nav-active" @endif>
                GTK 2026
            </a>
            <a href="{{ route('site.home') }}#portfolio" @if(request()->routeIs('portfolio.*')) aria-current="page" class="zn-nav-active" @endif>Karya Inovasi</a>
            <a href="{{ route('site.home') }}#blog" @if(request()->routeIs('blog.*')) aria-current="page" class="zn-nav-active" @endif>Artikel</a>
            <a href="{{ route('services') }}" @if(request()->routeIs('services')) aria-current="page" class="zn-nav-active" @endif>
                Jasa Aplikasi
            </a>
            <a href="{{ route('profil') }}" @if(request()->routeIs('profil')) aria-current="page" class="zn-nav-active" @endif>
                Profil &amp; CV
            </a>

            <button type="button" data-theme-toggle class="zn-theme-btn" aria-label="Ganti mode terang atau gelap" aria-pressed="false" title="Ganti ke Mode Gelap (Dark)">
                <span class="zn-icon-moon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </span>
                <span class="zn-icon-sun" style="display: none;" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </span>
            </button>

            <a href="{{ route('pembelajaran.index') }}" class="sales-nav-cta">
                Mulai Belajar <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="zn-mobile-controls">
            <button type="button" data-theme-toggle class="zn-theme-btn" aria-label="Ganti mode terang atau gelap" aria-pressed="false" title="Ganti tema">
                <span class="zn-icon-moon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </span>
                <span class="zn-icon-sun" style="display: none;" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </span>
            </button>

            <details class="sales-mobile-menu">
                <summary>
                    <span>Menu</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </summary>
                <div class="sales-mobile-links">
                    <a href="{{ route('site.home') }}" class="{{ request()->routeIs('site.home') ? 'zn-nav-active' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('pembelajaran.index') }}" class="{{ request()->is('pembelajaran*') ? 'zn-nav-active' : '' }}">
                        Portal Pembelajaran (PLB &amp; Python)
                    </a>
                    <a href="{{ route('gtk2026') }}" class="{{ request()->is('gtk2026*') ? 'zn-nav-active' : '' }}">Apresiasi GTK 2026</a>
                    <a href="{{ route('site.home') }}#portfolio" class="{{ request()->routeIs('portfolio.*') ? 'zn-nav-active' : '' }}">Karya &amp; Inovasi Digital</a>
                    <a href="{{ route('site.home') }}#blog" class="{{ request()->routeIs('blog.*') ? 'zn-nav-active' : '' }}">Artikel &amp; Catatan</a>
                    <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil') ? 'zn-nav-active' : '' }}">Profil &amp; Curriculum Vitae (CV)</a>
                    <a href="{{ route('kulapos') }}" class="{{ request()->routeIs('kulapos') ? 'zn-nav-active' : '' }}">Produk: KulaPOS</a>
                    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'zn-nav-active' : '' }}">Jasa Aplikasi Web</a>
                </div>
            </details>
        </div>
    </div>
</nav>