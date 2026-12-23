<?php

test('raport XII 6 presentation renders cleanly with noindex and thirteen unique slides', function (): void {
    $response = $this->get(route('raport.xii6'))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSeeText('Pembagian Raport')
        ->assertSeeText('Kelas XII 6')
        ->assertSeeText('Six Econesth — Semester Ganjil 2026/2027')
        ->assertSeeText('NIZAR SURYADI, ST.')
        ->assertSeeText('LISTIANINGSIH, S.Pd.')
        ->assertSeeText('Regina Salsabila Rahman')
        ->assertSeeText('Zayyin Al Haura R.')
        ->assertSee(route('site.home'), false)
        ->assertSee('id="fullscreen-toggle"', false)
        ->assertDontSee('contenteditable="true"', false)
        ->assertDontSee('placehold.co/600x400', false)
        ->assertDontSee('.lms-source-label', false);

    $html = $response->getContent();

    expect(substr_count($html, 'class="slide-container'))->toBe(13)
        ->and(substr_count($html, 'id="slide3"'))->toBe(1)
        ->and(substr_count($html, 'class="student-photo"'))->toBe(37);
});

test('raport XII 6 uses local school logo and homeroom teacher photo when present', function (): void {
    $this->get(route('raport.xii6'))
        ->assertOk()
        ->assertSee(asset('assets/gtk2026/profile/logo-sman4.png'), false)
        ->assertSee(asset('assets/gtk2026/profile/nizar.webp'), false);
});

test('raport XII 6 is excluded from the public sitemap', function (): void {
    $this->get(route('sitemap'))
        ->assertOk()
        ->assertDontSee(route('raport.xii6'));
});
