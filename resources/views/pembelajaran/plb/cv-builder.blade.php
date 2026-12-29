@extends('pembelajaran.plb.layout')

@section('title', 'Studio CV ATS & Etika Email (Paket Siap Lulus) — Zarnizar Learning PLB')
@section('meta_description', 'Buat CV ATS-Friendly 1 halaman langsung dari HP dengan memasukkan pengalaman proyek Bab 6, simpan ke PDF, dan pelajari etika mengirim email lamaran kerja atau beasiswa.')

@section('content')
<div id="plb-cv-page" class="py-4 py-lg-5">
    <div class="container">

        <!-- Breadcrumb & Controls -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 zl-no-print">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('pembelajaran.plb.index') }}" class="text-decoration-none">Beranda PLB</a></li>
                    <li class="breadcrumb-item active fw-bold" aria-current="page">Studio CV ATS & Etika Email</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span id="plb-cv-save-badge" class="zl-badge zl-badge-primary">
                    <i class="bi bi-device-ssd"></i> Auto-Save HP
                </span>
                <button type="button" id="plb-print-cv-btn" class="zl-btn zl-btn-primary btn-sm">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Cetak / Simpan CV (PDF)
                </button>
            </div>
        </div>

        <!-- Intro Header -->
        <div class="zl-card p-4 bg-white mb-4 zl-no-print">
            <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="zl-badge zl-badge-warning">Minggu 7 • Paket Siap Lulus / Ujian Praktik Individu</span>
                <span class="zl-badge zl-badge-success">1 Halaman Standar ATS</span>
            </div>
            <h1 class="h3 fw-bold text-dark mb-2">Studio CV ATS-Friendly & Etika Email Profesional</h1>
            <p class="small text-secondary mb-3">Ubah proyek Bab 6 Anda menjadi pengalaman nyata yang meyakinkan HRD perusahaan maupun panitia beasiswa kampus. Isi formulir di bawah langsung dari HP, lalu tekan <strong>Cetak / Simpan CV (PDF)</strong> — sistem hanya akan mencetak lembar CV bersih 1 halaman!</p>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="plb-cv-preset-umkm" class="btn btn-sm btn-outline-dark border-2 fw-semibold">
                    <i class="bi bi-shop text-warning"></i> Isi Contoh Jalur Kerja (Alumni UMKM)
                </button>
                <button type="button" id="plb-cv-preset-karier" class="btn btn-sm btn-outline-primary border-2 fw-semibold">
                    <i class="bi bi-mortarboard text-primary"></i> Isi Contoh Jalur Kuliah (Alumni Riset)
                </button>
            </div>
        </div>

        <!-- Editor + Live ATS CV Preview -->
        <div class="row g-4 mb-5">
            <!-- Left: Form Editor -->
            <div class="col-lg-5 plb-cv-editor-col zl-no-print">
                <div class="zl-card p-4 bg-white">
                    <h2 class="h5 fw-bold text-dark mb-3"><i class="bi bi-pencil-square text-primary"></i> Formulir Data CV</h2>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="nama">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1">Domisili</label>
                            <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="kota">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1">No. WhatsApp Aktif</label>
                            <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="wa">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1">Email Profesional</label>
                            <input type="email" class="form-control form-control-sm plb-lkpd-input" data-cv-field="email">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1">Link Portofolio / Web Proyek</label>
                            <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="portfolio">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Ringkasan Profil Singkat (2–3 Kalimat)</label>
                        <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-cv-field="ringkasan"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Pendidikan</label>
                        <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="pendidikan">
                    </div>

                    <hr class="my-3">
                    <div class="small fw-bold text-primary text-uppercase mb-2"><i class="bi bi-kanban"></i> Pengalaman Proyek Bab 6 PLB</div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Nama Proyek</label>
                        <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="proyek_judul">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Peran Anda (Tabel 6.3) & Periode</label>
                        <input type="text" class="form-control form-control-sm plb-lkpd-input" data-cv-field="proyek_peran">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Poin Pencapaian (1 baris = 1 poin peluru)</label>
                        <textarea rows="4" class="form-control form-control-sm plb-lkpd-input" data-cv-field="proyek_poin"></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold mb-1">Organisasi / Ekskul / Prestasi</label>
                        <textarea rows="2" class="form-control form-control-sm plb-lkpd-input" data-cv-field="organisasi"></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold mb-1">Keterampilan Digital & Soft Skill</label>
                        <textarea rows="3" class="form-control form-control-sm plb-lkpd-input" data-cv-field="skills"></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Live Clean ATS CV Preview -->
            <div class="col-lg-7 plb-cv-preview-col">
                <div class="d-flex justify-content-between align-items-center mb-2 zl-no-print">
                    <span class="small fw-bold text-muted text-uppercase"><i class="bi bi-eye"></i> Pratinjau CV ATS (Siap Cetak PDF)</span>
                    <span class="badge text-bg-light border">Format 1 Kolom Bersih</span>
                </div>

                <article class="plb-cv-paper" id="plb-cv-paper">
                    <header class="text-center pb-2 border-bottom border-dark">
                        <h1 id="cv-prev-nama">AHMAD FAUZAN</h1>
                        <div class="small text-dark" id="cv-prev-kontak">Tasikmalaya, Jawa Barat | 0812-3456-7890 | ahmad.fauzan@gmail.com</div>
                    </header>

                    <div class="plb-cv-section-title">Ringkasan Profil</div>
                    <p class="mb-2" id="cv-prev-ringkasan"></p>

                    <div class="plb-cv-section-title">Pendidikan</div>
                    <p class="fw-bold mb-2" id="cv-prev-pendidikan"></p>

                    <div class="plb-cv-section-title">Pengalaman Proyek</div>
                    <div class="fw-bold" id="cv-prev-proyek-judul"></div>
                    <div class="fst-italic small mb-1" id="cv-prev-proyek-peran"></div>
                    <ul class="ps-3 mb-2" id="cv-prev-proyek-list"></ul>

                    <div class="plb-cv-section-title">Pengalaman Organisasi & Prestasi</div>
                    <p class="mb-2" id="cv-prev-organisasi"></p>

                    <div class="plb-cv-section-title">Keterampilan</div>
                    <p class="mb-0" id="cv-prev-skills"></p>
                </article>
            </div>
        </div>

        <!-- ETIKA EMAIL PROFESIONAL & CHECKLIST ANTI-GAGAL -->
        <section class="plb-email-section zl-no-print">
            <div class="mb-3">
                <span class="zl-badge zl-badge-success mb-2">Etika Komunikasi Digital</span>
                <h2 class="h4 fw-bold text-dark mb-1">Template Email Profesional & Checklist Sebelum Klik Kirim</h2>
                <p class="small text-secondary mb-0">Salin salah satu template berikut ke aplikasi Gmail di HP Anda untuk praktik pengiriman CV (Minggu 7 / Ujian Praktik Individu).</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <!-- Template 1: Kerja -->
                    <div class="zl-code-block mb-3">
                        <div class="zl-code-header">
                            <span class="text-light small fw-semibold"><i class="bi bi-briefcase-fill text-warning me-1"></i> Template Email Lamaran Kerja</span>
                            <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 plb-copy-btn" data-copy-target="plb-tpl-email-kerja" data-copy-style="btn-outline-light">
                                <i class="bi bi-clipboard"></i> Salin
                            </button>
                        </div>
                        <pre class="plb-copy-pre" id="plb-tpl-email-kerja">Subjek: Lamaran Pekerjaan Staf Administrasi - [Nama Lengkap]

Yth. Bapak/Ibu HRD [Nama Perusahaan],

Dengan hormat,
Saya [Nama Lengkap], lulusan SMA Negeri 4 Tasikmalaya tahun 2027. Melalui email ini, saya mengajukan lamaran untuk posisi [Nama Posisi] di perusahaan yang Bapak/Ibu pimpin.

Saya menguasai pengolahan data menggunakan Google Sheets/Excel (SUM, AVERAGE, IF, COUNTIF, SUMIF, VLOOKUP), penyusunan dokumen profesional, kolaborasi cloud, serta berpengalaman membangun sistem pencatatan digital berbasis data.

Sebagai bahan pertimbangan, saya melampirkan CV (PDF) dan tautan portofolio proyek:
- Portofolio Proyek: [Tempel Link Viewer Drive / Canva Website]

Besar harapan saya dapat mengikuti tahap wawancara. Atas perhatian Bapak/Ibu, saya ucapkan terima kasih.

Hormat saya,
[Nama Lengkap]
No. WA: [08xx-xxxx-xxxx]</pre>
                    </div>

                    <!-- Template 2: Kuliah / Beasiswa -->
                    <div class="zl-code-block">
                        <div class="zl-code-header">
                            <span class="text-light small fw-semibold"><i class="bi bi-mortarboard-fill text-info me-1"></i> Template Email Pendaftaran Beasiswa / Organisasi Kampus</span>
                            <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 plb-copy-btn" data-copy-target="plb-tpl-email-kuliah" data-copy-style="btn-outline-light">
                                <i class="bi bi-clipboard"></i> Salin
                            </button>
                        </div>
                        <pre class="plb-copy-pre" id="plb-tpl-email-kuliah">Subjek: Permohonan Pendaftaran [Nama Beasiswa / Program] - [Nama Lengkap]

Yth. Panitia Seleksi [Nama Beasiswa / Kampus],

Dengan hormat,
Perkenalkan saya [Nama Lengkap], siswa kelas XII SMA Negeri 4 Tasikmalaya. Bersama email ini, saya mengirimkan berkas pendaftaran untuk mengikuti program [Nama Beasiswa / Program].

Selama di SMA, saya aktif mengembangkan keterampilan analisis data dan riset terapan menggunakan Google Forms & Sheets, menyusun laporan ilmiah rapi, serta memanfaatkan AI secara etis.

Terlampir saya sertakan CV (PDF) dan tautan hasil riset/portofolio saya:
- Portofolio: [Tempel Link Viewer]

Atas perhatian dan kesempatan yang diberikan, saya ucapkan terima kasih.

Hormat saya,
[Nama Lengkap]
No. WA: [08xx-xxxx-xxxx]</pre>
                    </div>
                </div>

                <!-- Right: 7-Point Email & Digital Footprint Checklist -->
                <div class="col-lg-5">
                    <div class="zl-card p-4 bg-white h-100">
                        <h3 class="h5 fw-bold text-dark mb-3"><i class="bi bi-shield-check text-success"></i> Checklist 7 Poin Sebelum Klik "Kirim"</h3>
                        @php
                            $emailChecks = [
                                'Alamat email pengirim memakai nama asli yang rapi (bukan nama game/alay).',
                                'Kolom Subjek sudah diisi jelas: [Tujuan/Posisi] - [Nama Lengkap].',
                                'Badan email tidak kosong, sopan, dan bebas singkatan chat (yg, dgn, bgt).',
                                'Nama file CV sudah rapi: CV_NamaLengkap_2027.pdf (bukan "download.pdf").',
                                'Link portofolio/Drive sudah dicek dalam mode Incognito (akses Pelihat/Viewer).',
                                'Akun Gmail sudah aktif Verifikasi 2 Langkah (2FA) & tidak pernah kirim OTP ke siapa pun.',
                                'Profil publik media sosial sudah dicek sopan dan aman bila dicari HRD/panitia.',
                            ];
                        @endphp
                        <div class="d-grid gap-2">
                            @foreach($emailChecks as $ecIdx => $ecText)
                            <label class="plb-check-item">
                                <input type="checkbox" class="plb-email-check" data-email-check="{{ $ecIdx }}">
                                <span class="small">{{ $ecText }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
