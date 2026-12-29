<?php

test('plb home renders cleanly with kaldik jabar timeline and two sub-themes', function (): void {
    $response = $this->get(route('pembelajaran.plb.index'))
        ->assertOk()
        ->assertSeeText('Zarnizar Learning')
        ->assertSeeText('Nizar Suryadi, S.T.')
        ->assertSeeText('SMA Negeri 4 Tasikmalaya')
        ->assertSeeText('7 Minggu • 35 JP (2+3 JP)')
        ->assertSeeText('11 Jan – 5 Feb 2027')
        ->assertSeeText('8 – 12 Feb 2027')
        ->assertSeeText('15 Feb – 5 Mar 2027')
        ->assertSeeText('8 – 19 Mar 2027')
        ->assertSeeText('22 Mar – 2 Apr 2027')
        ->assertSeeText('Digitalisasi & Sistem Pencatatan UMKM Sekitar')
        ->assertSeeText('Riset Mini & Pemetaan Kesiapan Kuliah/Kerja Siswa XII');

    expect($response->getContent())->toContain('plb-home-dashboard');
});

test('all seven weekly PLB pages render with 2+3 JP sessions, checklists, and quizzes', function (int $id): void {
    $response = $this->get(route('pembelajaran.plb.minggu', $id))
        ->assertOk()
        ->assertSeeText('Minggu 0'.$id)
        ->assertSeeText('Alur Kegiatan Kelas (Pola 2 JP + 3 JP)')
        ->assertSeeText('Target Selesai Minggu Ini')
        ->assertSeeText('Periksa Jawaban Kuis');

    if (in_array($id, [2, 4], true)) {
        expect($response->getContent())->toContain('plb-sheets-simulator');
    }
})->with([1, 2, 3, 4, 5, 6, 7]);

test('invalid PLB week ID returns 404', function (): void {
    $this->get('/pembelajaran/plb/minggu/0')->assertNotFound();
    $this->get('/pembelajaran/plb/minggu/8')->assertNotFound();
});

test('LKPD digital page renders Tables 6.1 to 6.13 with print support', function (): void {
    $this->get(route('pembelajaran.plb.lkpd'))
        ->assertOk()
        ->assertSeeText('LKPD Digital Bab 6: Praktik Lintas Bidang')
        ->assertSeeText('Tabel 6.1 — Catatan Arahan Guru')
        ->assertSeeText('Tabel 6.2 & 6.3 — Susunan Anggota & Peran Kerja')
        ->assertSeeText('Tabel 6.4 — Rencana Kerja 4–5 Minggu')
        ->assertSeeText('Tabel 6.6 & 6.7 — Jurnal Kelompok & Log Aktivitas')
        ->assertSeeText('Tabel 6.9, 6.10 & 6.11 — Asesmen Kelompok, Pribadi & Teman')
        ->assertSeeText('Tabel 6.12 & 6.13 — Refleksi & Keterkaitan Elemen Informatika')
        ->assertSeeText('Cetak LKPD / Simpan PDF');
});

test('CV ATS builder and email etiquette page renders cleanly', function (): void {
    $response = $this->get(route('pembelajaran.plb.cv'))
        ->assertOk()
        ->assertSeeText('Studio CV ATS-Friendly & Etika Email Profesional')
        ->assertSeeText('Cetak / Simpan CV (PDF)')
        ->assertSeeText('Template Email Lamaran Kerja')
        ->assertSeeText('Checklist 7 Poin Sebelum Klik');

    expect($response->getContent())->toContain('plb-cv-paper');
});

test('PLB asesmen page renders 10 questions with KKTP 75 and identity fields', function (): void {
    $response = $this->get(route('pembelajaran.plb.asesmen'))
        ->assertOk()
        ->assertSeeText('Asesmen Akhir Bab 6')
        ->assertSeeText('KKTP: 75 Poin')
        ->assertSeeText('Identitas Siswa');

    for ($i = 1; $i <= 10; $i++) {
        expect($response->getContent())->toContain('plb-soal-'.$i);
        expect($response->getContent())->toContain('name="q'.$i.'"');
    }
});

test('PLB hasil page renders with breakdown and print controls', function (): void {
    $this->get(route('pembelajaran.plb.hasil'))
        ->assertOk()
        ->assertSeeText('Hasil Asesmen Bab 6 Praktik Lintas Bidang')
        ->assertSeeText('Standar KKTP: 75')
        ->assertSeeText('Cetak Hasil / Simpan PDF')
        ->assertSeeText('Rincian Jawaban & Pembahasan Soal');
});

test('Python pembelajaran navbar and portal hub link cleanly to PLB Semester Genap module', function (): void {
    $this->get(route('pembelajaran.index'))
        ->assertOk()
        ->assertSeeText('Masuk Modul Bab 6 PLB')
        ->assertSee(route('pembelajaran.plb.index'), false);

    $this->get(route('pembelajaran.python.index'))
        ->assertOk()
        ->assertSeeText('PLB Sem. Genap')
        ->assertSeeText('Menu Modul')
        ->assertSee(route('pembelajaran.plb.index'), false);
});
