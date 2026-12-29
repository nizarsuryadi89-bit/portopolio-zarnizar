<?php

use Database\Factories\PortfolioFactory;

test('homepage clarifies entity positioning, summary block, profile link, and JSON-LD', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('<title>Zarnizar | Pembelajaran Informatika, Python &amp; Solusi Digital Tasikmalaya</title>', false)
        ->assertSee('Media pembelajaran Informatika dan Python untuk siswa, dokumentasi inovasi SASTI, serta jasa pengembangan aplikasi web untuk sekolah dan UMKM di Tasikmalaya.')
        ->assertSeeText('Apa itu Zarnizar?')
        ->assertSee('Profil Nizar Suryadi, S.T.')
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"WebSite"', false)
        ->assertSee('"@type":"Person"', false);
});

test('python learning hub and lessons expose natural topic anchors, OG tags, and JSON-LD', function (): void {
    $this->get(route('pembelajaran.index'))
        ->assertOk()
        ->assertSeeText('Pilih Materi Pembelajaran Anda')
        ->assertSee('property="og:title"', false);

    $this->get(route('pembelajaran.python.index'))
        ->assertOk()
        ->assertSeeText('materi belajar Python untuk siswa SMA/SMK')
        ->assertSeeText('membaca kode Python langkah demi langkah')
        ->assertSeeText('Pertanyaan yang dijawab')
        ->assertSeeText('apa itu variabel Python')
        ->assertSeeText('cara membaca if-else Python')
        ->assertSeeText('cara membaca perulangan for Python')
        ->assertSeeText('latihan membaca kode Python')
        ->assertSee('property="og:title"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('"@type":"Course"', false);

    foreach ([1, 2, 3, 4] as $id) {
        $this->get(route('pembelajaran.pertemuan', $id))
            ->assertOk()
            ->assertSeeText('Kurikulum membaca kode Python')
            ->assertSee('"@type":"LearningResource"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }
});

test('jasa-aplikasi acts as a local landing page with case study anchors, NAP block, and JSON-LD', function (): void {
    $sasti = PortfolioFactory::new()->create([
        'title' => 'SASTI Sistem Aplikasi Sekolah Terintegrasi',
        'slug' => 'sasti-sistem-aplikasi-sekolah-terintegrasi',
    ]);
    $coreErp = PortfolioFactory::new()->create([
        'title' => 'Core ERP Sistem Percetakan',
        'slug' => 'core-erp-sistem',
    ]);

    $this->get(route('services'))
        ->assertOk()
        ->assertSeeText('Jasa pengembangan aplikasi web untuk sekolah, UMKM, dan percetakan di Tasikmalaya')
        ->assertSeeText('sistem informasi sekolah')
        ->assertSeeText('kasir Android offline')
        ->assertSeeText('ERP percetakan')
        ->assertSee(route('portfolio.show', $sasti->slug), false)
        ->assertSee(route('portfolio.show', $coreErp->slug), false)
        ->assertSee(route('kulapos'), false)
        ->assertSeeText('Zarnizar / Nizar Suryadi, S.T.')
        ->assertSeeText('Tasikmalaya')
        ->assertSeeText('konsultasi online')
        ->assertSee('"@type":"ProfessionalService"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('href="'.route('profil').'"', false)
        ->assertDontSee('#about', false);
});

test('gtk2026 exposes a static SASTI entity summary, service headings, case study link, OG tags, and JSON-LD', function (): void {
    $response = $this->get(route('gtk2026'))
        ->assertOk()
        ->assertSeeText('SASTI adalah Sistem Aplikasi Sekolah Terintegrasi yang dikembangkan Nizar Suryadi untuk mendukung administrasi, pembelajaran, BK, komunikasi orang tua, dan layanan sekolah di SMA Negeri 4 Tasikmalaya.')
        ->assertSeeText('Administrasi & Presensi Digital')
        ->assertSeeText('BK & E-Konseling')
        ->assertSeeText('studi kasus SASTI untuk digitalisasi sekolah')
        ->assertSee(route('portfolio.show', config('gtk2026.case_study_slug')), false)
        ->assertSee('property="og:title"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('"@type":"SoftwareApplication"', false);

    expect(substr_count($response->getContent(), ' data-slide data-label='))->toBe(8);
});
