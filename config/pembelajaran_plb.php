<?php

return [
    'meta' => [
        'nama' => 'Zarnizar Learning',
        'judul' => 'Praktik Lintas Bidang: Solusi Digital UMKM & Kesiapan Pasca-SMA',
        'judul_singkat' => 'PLB Sem. Genap',
        'subjudul' => 'Pembelajaran Informatika Kelas XII Semester Genap — SMA Negeri 4 Tasikmalaya',
        'tahun_ajaran' => '2026/2027',
        'semester' => 'Semester Genap (Januari – Maret 2027)',
        'pengajar' => [
            'nama' => 'Nizar Suryadi, S.T.',
            'peran' => 'Guru Informatika',
            'sekolah' => 'SMA Negeri 4 Tasikmalaya',
            'website' => 'https://zarnizar.com',
        ],
        'deskripsi' => 'Microsite pembelajaran interaktif Bab 6 Praktik Lintas Bidang Informatika Kelas XII SMA Negeri 4 Tasikmalaya berbasis 100% smartphone (HP). Diselaraskan dengan Kaldik Provinsi Jawa Barat 2026/2027 (7 minggu efektif, 35 JP) untuk bekal dunia kerja dan kuliah.',
        'durasi' => '7 Minggu Efektif × 5 JP (2 JP + 3 JP) = 35 JP',
        'kktp_threshold' => 75,
        'fokus' => 'Mobile-First Project-Based Learning: Google Forms, Google Sheets (Database & Rumus), Literasi AI Etis, Canva, Laporan Kolaboratif, serta Paket Siap Lulus (CV ATS & Etika Email).',
        'referensi_kaldik' => 'Pedoman Kalender Pendidikan Provinsi Jawa Barat TA 2026/2027 (Surat Kadisdik Prov. Jabar No. 30234/PK.02.01.05/PSMA)',
    ],

    'kaldik' => [
        [
            'periode' => '11 Jan – 5 Feb 2027',
            'label' => 'Fase Pra-Ramadan (4 Minggu Penuh)',
            'status' => 'efektif',
            'badge_class' => 'zl-badge-primary',
            'keterangan' => 'Minggu 1–4 (20 JP penuh). Fokus pembekalan skill HP, observasi lapangan UMKM/survei, dan membangun Prototipe Database Google Forms + Sheets saat jam normal.',
        ],
        [
            'periode' => '8 – 12 Feb 2027',
            'label' => 'Prakiraan Libur Awal Ramadan 1448 H',
            'status' => 'libur',
            'badge_class' => 'zl-badge-warning',
            'keterangan' => '1 minggu jeda libur awal puasa. Target sebelum libur: Prototipe Google Forms + Sheets kelompok sudah berjalan.',
        ],
        [
            'periode' => '15 Feb – 5 Mar 2027',
            'label' => 'Fase Ramadan (3 Minggu Padat & Ringan)',
            'status' => 'ramadan',
            'badge_class' => 'zl-badge-success',
            'keterangan' => 'Minggu 5–7 (15 JP penyesuaian Ramadan/SmartTren). Fokus aktivitas dalam kelas: analisis data, infografis, laporan, demo proyek, dan Paket Siap Lulus (CV ATS & Etika Email).',
        ],
        [
            'periode' => '8 – 19 Mar 2027',
            'label' => 'Prakiraan Libur Idul Fitri 1448 H',
            'status' => 'libur',
            'badge_class' => 'zl-badge-danger',
            'keterangan' => '2 minggu libur Hari Raya Idul Fitri (dan Hari Raya Nyepi 9 Maret). Seluruh nilai proyek & CV ditargetkan tuntas sebelum 8 Maret.',
        ],
        [
            'periode' => '22 Mar – 2 Apr 2027',
            'label' => 'Prakiraan ASAJ / Ujian Sekolah SMA',
            'status' => 'ujian',
            'badge_class' => 'zl-badge-dark',
            'keterangan' => 'Asesmen Sumatif Akhir Jenjang Kelas XII. Proyek Bab 6 & CV ATS dapat dijadikan portofolio Ujian Praktik Informatika.',
        ],
    ],

    'subtema' => [
        'umkm' => [
            'kode' => 'Sub-Tema A',
            'jalur' => 'Fokus Jalur Kerja & Wirausaha',
            'judul' => 'Digitalisasi & Sistem Pencatatan UMKM Sekitar',
            'adaptasi' => 'Adaptasi Proyek A Buku Paket (Kewirausahaan & Penghitungan Nilai Ekonomi)',
            'deskripsi' => 'Kelompok mengobservasi 1 UMKM nyata di sekitar sekolah/rumah (kantin, warung kopi, laundry, toko kelontong, atau usaha keluarga), lalu membangun sistem pencatatan pesanan & laba rugi otomatis via HP.',
            'objek' => 'Kantin sekolah, kedai minuman/makanan, laundry, fotokopi, atau usaha mikro keluarga/tetangga.',
            'keluaran' => [
                'Diagram Alir (Flowchart) alur pemesanan hingga rekap keuangan UMKM (Canva).',
                'Prototipe Aplikasi Database di HP: Google Forms (kasir/order) + Google Sheets (Database Harga + Kalkulator Omzet & Laba otomatis memakai VLOOKUP, IF, SUMIF + Grafik).',
                'Poster Infografis / Konten Promosi Digital & Katalog Web Mini (Canva Website / Blog).',
                'Laporan Proyek Profesional (Google Docs) + Jurnal Aktivitas (Tabel 6.6–6.7).',
            ],
            'bekal' => 'Skill admin/kasir digital, rumus Spreadsheet dunia kerja, komunikasi klien, dan portofolio nyata untuk melamar kerja.',
        ],
        'karier' => [
            'kode' => 'Sub-Tema B',
            'jalur' => 'Fokus Jalur Kuliah & Karier',
            'judul' => 'Riset Mini & Pemetaan Kesiapan Kuliah/Kerja Siswa XII',
            'adaptasi' => 'Adaptasi Proyek B Buku Paket (Pengolahan Data Lapangan & Sistem Rekomendasi)',
            'deskripsi' => 'Kelompok melakukan riset survei nyata terhadap siswa kelas XII SMAN 4 Tasikmalaya serta mengumpulkan data syarat PTN/beasiswa/lowongan kerja, lalu membangun dashboard analisis & kalkulator kesiapan via HP.',
            'objek' => 'Responden siswa kelas XII SMAN 4 Tasikmalaya (min. 25 responden) + referensi resmi SNBP/SNBT/KIP-K/lowongan kerja.',
            'keluaran' => [
                'Diagram Alir (Flowchart) alur pengambilan keputusan pasca-SMA atau sistem survei (Canva).',
                'Prototipe Aplikasi Database di HP: Google Forms (kuesioner) + Google Sheets (Database Referensi Jurusan/Kerja + Dashboard Analisis COUNTIF/AVERAGE/IF + Grafik).',
                'Poster Infografis "Peta Minat & Panduan Kesiapan Lulusan SMAN 4" + Publikasi Web Mini/Blog.',
                'Laporan Riset Mini ala Akademik (Google Docs) + Jurnal Aktivitas (Tabel 6.6–6.7).',
            ],
            'bekal' => 'Skill riset survei & statistik deskriptif untuk tugas kuliah/skripsi, penulisan laporan ilmiah rapi, dan pemetaan masa depan sendiri.',
        ],
    ],

    'peran_tim' => [
        [
            'no' => 1,
            'buku' => 'Ketua Proyek',
            'industri' => 'Project Manager',
            'tugas' => [
                'Menyusun jadwal kerja (Tabel 6.4) & membagi tugas tim secara adil.',
                'Mengoordinasikan grup kerja, memantau progres mingguan, dan memastikan deadline tercapai.',
                'Mengompilasi laporan akhir serta mengoordinasikan latihan presentasi.',
            ],
        ],
        [
            'no' => 2,
            'buku' => 'Pencari Data',
            'industri' => 'Field Researcher',
            'tugas' => [
                'Melakukan wawancara pemilik UMKM atau menyebarkan kuesioner survei Google Forms.',
                'Mengumpulkan data referensi valid (harga modal/jual atau syarat kampus/beasiswa/kerja).',
                'Menyusun data mentah rapi ke dalam tabel awal di Google Sheets.',
            ],
        ],
        [
            'no' => 3,
            'buku' => 'Analisa Data',
            'industri' => 'Data Analyst',
            'tugas' => [
                'Mengolah data di Google Sheets menggunakan rumus (SUM, AVERAGE, IF, COUNTIF, SUMIF, VLOOKUP).',
                'Membuat grafik visual dan merumuskan temuan serta prediksi tren masa depan (Tabel 6.5).',
                'Melakukan verifikasi fakta (fact-checking) terhadap hasil analisis dibantu AI.',
            ],
        ],
        [
            'no' => 4,
            'buku' => 'Pembuat Prototipe',
            'industri' => 'System / No-Code Builder',
            'tugas' => [
                'Merancang struktur 3 sheet database (Master Data, Respon Forms, Kalkulator Otomatis).',
                'Menghubungkan Google Forms ke Google Sheets dan menguji input data lewat HP.',
                'Mendokumentasikan cara pakai prototipe (dan pengayaan web mini bila memungkinkan).',
            ],
        ],
        [
            'no' => 5,
            'buku' => 'Presentasi Data',
            'industri' => 'UI/Visual Designer',
            'tugas' => [
                'Merancang Diagram Alir (Flowchart), Poster Infografis, dan Slide Presentasi di Canva HP.',
                'Menata layout laporan Google Docs agar rapi dan mudah dibaca.',
                'Memublikasikan hasil proyek ke Canva Website atau Blogspot (Tabel 6.8).',
            ],
        ],
    ],

    'minggu' => [
        1 => [
            'id' => 1,
            'nomor' => '01',
            'tanggal' => '11 – 15 Januari 2027',
            'fase' => 'Pra-Ramadan',
            'fase_badge' => 'zl-badge-primary',
            'durasi' => '5 JP (Sesi A: 2 JP + Sesi B: 3 JP)',
            'judul' => 'Kick-Off Proyek Bab 6 & Kolaborasi Cloud via HP',
            'judul_singkat' => 'Kick-Off & Kolaborasi Cloud',
            'ringkasan' => 'Memahami alur Praktik Lintas Bidang (Bab 6), membentuk tim dengan 5 peran kerja dunia nyata, memilih Sub-Tema UMKM atau Riset Kuliah/Kerja, serta membangun ruang kerja kolaboratif di Google Drive & Docs lewat HP.',
            'keterkaitan_buku' => 'Sub-bab A–E, Tabel 6.1 (Arahan Guru), Tabel 6.2–6.3 (Anggota & Peran), Tabel 6.4 (Rencana Kerja)',
            'tujuan' => [
                'Memilih salah satu sub-tema proyek (UMKM Sekitar atau Riset Kesiapan Kuliah/Kerja) sesuai minat kelompok.',
                'Membentuk kelompok (4–5 orang) dan membagi 5 peran kerja profesional sesuai Tabel 6.3.',
                'Membuat folder kolaborasi Google Drive dengan pengaturan akses yang aman melalui HP.',
                'Menyusun Rencana Kerja 4–5 minggu (Tabel 6.4) dan draf awal instrumen observasi secara kolaboratif di Google Docs.',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (90 Menit) • Pengarahan & Pembentukan Tim',
                    'langkah' => [
                        'Guru menjelaskan peta 7 minggu sesuai Kaldik Jabar 2026/2027 dan 2 pilihan sub-tema (UMKM vs Riset Kuliah/Kerja).',
                        'Siswa mencatat poin pengarahan ke format Tabel 6.1 (Catatan Arahan Guru) pada menu LKPD Digital.',
                        'Pembentukan kelompok berisi 4–5 orang dan pembagian 5 peran (Ketua/PM, Pencari Data, Analisa Data, Pembuat Prototipe, Presentasi Data).',
                        'Setiap kelompok menetapkan objek nyata: nama UMKM target (Sub-Tema A) atau fokus topik riset siswa XII (Sub-Tema B).',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (135 Menit) • Studio Praktik Google Drive & Docs di HP',
                    'langkah' => [
                        'Ketua Proyek membuat 1 folder utama di Google Drive HP dengan format nama: PLB_XII-[Kelas]_Kelompok[No]_[NamaProyek].',
                        'Ketua membagikan akses Editor ke email semua anggota tim dan akses Komentator/Viewer ke email guru.',
                        'Seluruh anggota masuk ke 1 dokumen Google Docs bersama di HP untuk menyusun: Judul Proyek, Latar Belakang Singkat, Tabel 6.2–6.4, dan draf 5–8 pertanyaan wawancara/survei.',
                        'Latihan ekspor dokumen ke PDF langsung dari aplikasi Google Docs HP (Menu ⋮ → Bagikan & Ekspor → Simpan sebagai PDF).',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Budaya Kerja Tim Modern (5 Peran Tabel 6.3)',
                    'deskripsi' => 'Di dunia kerja maupun organisasi kampus, proyek tidak dikerjakan oleh 1 orang saja lalu yang lain hanya nitip nama. Pembagian peran memastikan setiap anggota punya portofolio tanggung jawab yang jelas.',
                    'poin' => [
                        'Gunakan penamaan file yang konsisten: 01_Proposal, 02_Database_Sheets, 03_Laporan_Akhir.',
                        'Simpan semua file di 1 Folder Google Drive tim agar tidak tercecer di chat WhatsApp.',
                        'Catatan rapat & pembagian tugas yang rapi menjadi bukti kerja nyata di CV nantinya.',
                    ],
                ],
                [
                    'judul' => '2. Manajemen Akses Cloud & Kolaborasi HP',
                    'deskripsi' => 'Kesalahan paling sering pelamar kerja dan mahasiswa adalah mengirim link Google Drive yang masih terkunci ("Perlu Izin Akses"). Mengatur izin akses dengan benar adalah etika digital wajib.',
                    'poin' => [
                        'Internal tim: gunakan izin "Editor" khusus alamat email anggota kelompok.',
                        'Pengumpulan ke guru / HRD: gunakan "Siapa saja yang memiliki link → Pelihat (Viewer)" agar file tidak rusak teredit orang lain.',
                        'Aktifkan Mode Tata Letak Cetak (Print Layout) di Google Docs HP agar tampilan margin dan tabel terlihat rapi.',
                    ],
                ],
            ],
            'tips_hp' => [
                'Install 4 aplikasi ringan gratis di HP: Google Drive, Google Docs, Google Sheets, dan Canva (login pakai akun @belajar.id jika tersedia agar penyimpanan lega & Canva Edu gratis).',
                'Di Google Docs HP, aktifkan toggle "Tata letak cetak" (menu titik tiga kanan atas) supaya posisi tabel & halaman terlihat persis seperti di laptop.',
                'Untuk menyalin link folder Drive: tekan titik tiga (⋮) di folder → Kelola akses → ubah ke "Siapa saja yang memiliki link" → Salin link.',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Target Minggu 1 — Sub-Tema A (UMKM Sekitar)',
                    'isi' => 'Tentukan 1 UMKM nyata yang mudah dijangkau (misal kantin sekolah, warung seblak, kedai kopi, laundry, atau usaha keluarga). Susun 6 pertanyaan wawancara singkat: daftar menu/barang, harga modal & jual, cara pencatatan saat ini, dan kendala harian pemilik usaha.',
                ],
                'karier' => [
                    'judul' => 'Target Minggu 1 — Sub-Tema B (Riset Kuliah & Kerja)',
                    'isi' => 'Tentukan fokus riset kelas XII SMAN 4 (misal: "Pemetaan Minat Kuliah vs Kerja & Kendala Persiapan Siswa XII"). Susun 8 pertanyaan kuesioner terukur (pilihan ganda & skala 1–5) supaya mudah dihitung persentasenya di Google Sheets.',
                ],
            ],
            'copy_blocks' => [
                [
                    'label' => 'Format Struktur Folder Google Drive Kelompok',
                    'bahasa' => 'struktur-folder.txt',
                    'isi' => "PLB_XII-1_Kelompok01_NamaProyek/\n├── 01_Rencana_Kerja_dan_Jurnal (Sheets)\n├── 02_Instrumen_Survei_atau_Kasir (Forms)\n├── 03_Prototipe_Database_Utama (Sheets)\n├── 04_Desain_Flowchart_dan_Infografis (Canva/PNG)\n└── 05_Laporan_Akhir_Proyek (Docs & PDF)",
                ],
            ],
            'checklist' => [
                'Kelompok beranggotakan 4–5 orang telah terbentuk dan 5 peran (Tabel 6.3) disepakati.',
                'Sub-Tema (A: UMKM atau B: Riset Kuliah/Kerja) dan objek observasi sudah ditetapkan.',
                'Folder Google Drive kelompok dibuat dan semua anggota sudah memiliki akses Editor.',
                'Rencana Kerja 4–5 minggu (Tabel 6.4) dan draf pertanyaan awal sudah tersimpan di Drive.',
            ],
            'kuis' => [
                [
                    'id' => 'm1_q1',
                    'pertanyaan' => 'Saat mengumpulkan link folder hasil proyek Bab 6 ke guru atau melampirkan link portofolio di CV untuk HRD, pengaturan akses Google Drive yang PALING tepat adalah...',
                    'pilihan' => [
                        'A. Dibatasi (Restricted) tanpa menambahkan email siapa pun.',
                        'B. Siapa saja yang memiliki link sebagai Editor agar guru/HRD bebas mengubah file.',
                        'C. Siapa saja yang memiliki link sebagai Pelihat (Viewer) agar dapat langsung dibuka tanpa risiko file berubah/terhapus.',
                        'D. Mengirim file satu per satu lewat pesan WhatsApp tanpa folder.',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Pengaturan "Siapa saja yang memiliki link — Pelihat (Viewer)" mencegah error "Perlu Izin Akses" sekaligus melindungi dokumen asli dari perubahan tidak sengaja.',
                ],
                [
                    'id' => 'm1_q2',
                    'pertanyaan' => 'Berdasarkan Tabel 6.3 Buku Paket Informatika Kelas XII, anggota tim yang bertugas merancang rumus pengolahan data, membaca grafik, dan membuat prediksi berdasarkan data adalah peran...',
                    'pilihan' => [
                        'A. Ketua Proyek (Project Manager)',
                        'B. Analisa Data (Data Analyst)',
                        'C. Presentasi Data (Designer)',
                        'D. Pencari Data (Field Researcher)',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Peran Analisa Data (Data Analyst) berfokus pada mencermati tabel/grafik, mengolah angka dengan rumus, dan merumuskan pemanfaatan serta prediksi dari data.',
                ],
                [
                    'id' => 'm1_q3',
                    'pertanyaan' => 'Mengapa seluruh dokumen proyek sebaiknya disimpan terpusat di 1 Folder Google Drive bersama, bukan tersebar di penyimpanan lokal HP masing-masing anggota?',
                    'pilihan' => [
                        'A. Supaya file lebih cepat penuh di memori internal HP.',
                        'B. Memudahkan kolaborasi real-time, mencegah versi file ganda (bentrok), dan aman jika salah satu HP bermasalah.',
                        'C. Karena Google Docs tidak bisa dibuka jika tidak memakai komputer.',
                        'D. Agar siswa tidak perlu lagi membagi peran kerja kelompok.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Penyimpanan cloud terpusat mendukung kolaborasi serentak (real-time), histori revisi otomatis, dan mencegah kehilangan data proyek bila ada perangkat yang rusak/tertinggal.',
                ],
            ],
            'refleksi' => 'Tim yang solid bukan tim yang anggotanya paling pintar sendirian, melainkan tim yang pembagian perannya jelas dan dokumennya rapi sejak hari pertama.',
        ],

        2 => [
            'id' => 2,
            'nomor' => '02',
            'tanggal' => '18 – 22 Januari 2027',
            'fase' => 'Pra-Ramadan',
            'fase_badge' => 'zl-badge-primary',
            'durasi' => '5 JP (Sesi A: 2 JP + Sesi B: 3 JP)',
            'judul' => 'Bootcamp Skill Inti: Google Forms, Google Sheets & Literasi AI',
            'judul_singkat' => 'Google Sheets, Forms & AI',
            'ringkasan' => 'Menguasai skill nomor 1 paling dicari dunia kerja dan kuliah langsung dari HP: merancang Google Forms yang terhubung otomatis ke Google Sheets, menguasai 6 rumus wajib (SUM, AVERAGE, IF, COUNTIF, SUMIF, VLOOKUP), serta memakai AI secara cerdas dan etis.',
            'keterkaitan_buku' => 'Pondasi Analisis Data (AD), Konsep Database Prototipe Proyek A & B (hal. 178 & 180)',
            'tujuan' => [
                'Merancang Google Forms terstruktur dan menghubungkannya secara otomatis ke Google Sheets.',
                'Menggunakan 6 rumus wajib kerja & kuliah di Google Sheets HP: SUM, AVERAGE, IF, COUNTIF, SUMIF, dan VLOOKUP.',
                'Membuat grafik otomatis dari tabel rekap data langsung di aplikasi Google Sheets HP.',
                'Menerapkan teknik prompting AI yang efektif untuk membantu riset dan pembuatan rumus, disertai prinsip fact-checking & anti-plagiarisme.',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (90 Menit) • Konsep Database Sederhana & Literasi AI Etis',
                    'langkah' => [
                        'Guru menjelaskan konsep 3 lapis sistem data: Input (Google Forms) → Database & Master Tabel (Google Sheets) → Output/Dashboard (Rumus & Grafik).',
                        'Bedah 6 rumus wajib dunia kerja & kuliah: kapan pakai SUM/AVERAGE, kapan pakai IF, bedanya COUNTIF vs SUMIF, dan keajaiban VLOOKUP untuk mengambil harga otomatis dari tabel master.',
                        'Workshop Literasi AI Etis dengan rumus prompt R-T-K-F (Peran – Tugas – Konteks – Format) + cara menguji jawaban AI agar tidak terjebak halusinasi.',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (135 Menit) • Praktik Intensif Google Sheets & Forms di HP',
                    'langkah' => [
                        'Siswa mencoba Simulator Rumus Interaktif di halaman ini terlebih dahulu untuk memahami logika setiap rumus.',
                        'Buka aplikasi Google Sheets di HP, buat 2 tab: "Master_Data" dan "Transaksi" (atau "Responden").',
                        'Ketik langsung 6 rumus wajib pada data latihan (10 baris data dummy UMKM / survei) hingga tidak ada error (#N/A, #REF!, #VALUE!).',
                        'Sisipkan 1 Grafik Batang/Lingkaran di Google Sheets HP (ikon + → Diagram) dan uji 1 prompt AI untuk membantu memecahkan error rumus.',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Enam Rumus Wajib Kerja & Kuliah (Spreadsheet)',
                    'deskripsi' => 'Hampir semua tes admin kerja (Excel Test) dan pengolahan data tugas kuliah berputar pada 6 fungsi inti ini. Kuasai logikanya, bukan sekadar menghafal.',
                    'poin' => [
                        '=SUM(C2:C20) dan =AVERAGE(C2:C20) → menjumlahkan total & mencari rata-rata.',
                        '=IF(D2>=75; "Tuntas"; "Belum") → mengambil keputusan otomatis berdasarkan syarat.',
                        '=COUNTIF(B2:B20; "Kuliah") → menghitung berapa banyak data yang cocok dengan kategori tertentu.',
                        '=SUMIF(B2:B20; "Kopi Susu"; E2:E20) → menjumlahkan omzet khusus 1 produk tertentu.',
                        '=VLOOKUP(B2; Master!$A$2:$C$10; 2; FALSE) → mengambil harga otomatis dari tabel Master berdasarkan nama/kode barang!',
                    ],
                ],
                [
                    'judul' => '2. Literasi AI Etis: Rumus Prompt R-T-K-F & Cek Fakta',
                    'deskripsi' => 'AI (Gemini/ChatGPT) adalah asisten berpikir, bukan mesin copy-paste. Di kampus maupun kantor, ketahuan copy-paste mentah tanpa cek fakta bisa merusak reputasi.',
                    'poin' => [
                        'R (Role/Peran): "Bertindaklah sebagai mentor Google Sheets..."',
                        'T (Task/Tugas): "...buatkan rumus VLOOKUP untuk mengambil harga jual..."',
                        'K (Konteks): "...data nama menu ada di B2, tabel master di sheet Master sel A2:C15..."',
                        'F (Format): "...jelaskan arti tiap bagian rumusnya dalam 3 poin singkat."',
                        'Wajib cek ulang: jalankan rumusnya di Sheets sendiri & verifikasi data/angka ke sumber resmi!',
                    ],
                ],
            ],
            'tips_hp' => [
                'Perhatian pemisah argumen di Google Sheets HP: jika bahasa HP/akun Indonesia, pemisah rumus pakai titik koma (;). Jika bahasa Inggris, pakai koma (,). Contoh: =IF(A2>10; "Ya"; "Tidak").',
                'Gunakan tanda dolar ($) seperti Master!$A$2:$C$10 (absolut) agar rentang tabel Master tidak bergeser saat rumus disalin ke baris bawah.',
                'Untuk menyalin rumus ke bawah di HP: tap sel rumus → tarik titik biru sudut kanan bawah ke baris terakhir → tap tahan area blok → pilih "Isi otomatis" (Autofill).',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Contoh Penerapan Rumus — Sub-Tema A (UMKM)',
                    'isi' => 'Di Sheet Transaksi: kolom Harga Satuan ditarik otomatis dari Master_Produk pakai =VLOOKUP(C2; Master_Produk!$A$2:$D$20; 3; FALSE). Lalu Total Bayar = D2*E2, dan di Dashboard gunakan =SUMIF(Transaksi!C:C; "Es Teh"; Transaksi!F:F) untuk melihat omzet per menu!',
                ],
                'karier' => [
                    'judul' => 'Contoh Penerapan Rumus — Sub-Tema B (Riset Kuliah/Kerja)',
                    'isi' => 'Di Dashboard Survei: hitung jumlah peminat kuliah pakai =COUNTIF(Respon!C2:C50; "Kuliah"), hitung persentase pakai =B2/COUNTA(Respon!$C$2:$C$50), dan beri status kesiapan otomatis pakai =IF(E2>=4; "Sangat Siap"; IF(E2>=3; "Cukup Siap"; "Perlu Persiapan")).',
                ],
            ],
            'has_sheets_simulator' => true,
            'copy_blocks' => [
                [
                    'label' => 'Kumpulan 6 Rumus Siap Pakai Google Sheets (Locale Indonesia / Titik Koma)',
                    'bahasa' => 'rumus-sheets.txt',
                    'isi' => "// 1. Total & Rata-rata\n=SUM(F2:F50)\n=AVERAGE(F2:F50)\n\n// 2. Logika Keputusan Otomatis (IF)\n=IF(F2>=100000; \"Target Tercapai\"; \"Perlu Promo\")\n\n// 3. Hitung Jumlah Kategori (COUNTIF)\n=COUNTIF(C2:C50; \"Kuliah\")\n\n// 4. Jumlahkan Total per Kategori (SUMIF)\n=SUMIF(C2:C50; \"Kopi Susu\"; F2:F50)\n\n// 5. Ambil Harga Otomatis dari Tabel Master (VLOOKUP)\n=VLOOKUP(C2; Master!\$A\$2:\$D\$20; 3; FALSE)",
                ],
                [
                    'label' => 'Template Prompt AI Cerdas (R-T-K-F) untuk Bantu Rumus Google Sheets',
                    'bahasa' => 'prompt-ai-rumus.txt',
                    'isi' => "Bertindaklah sebagai guru Informatika yang sabar.\nSaya sedang membuat aplikasi rekap di Google Sheets lewat HP (pengaturan bahasa Indonesia, pemisah titik koma).\nKonteks:\n- Sheet 'Master' kolom A = Nama Produk, kolom B = Harga Modal, kolom C = Harga Jual.\n- Sheet 'Transaksi' kolom B = Nama Produk, kolom C = Jumlah Beli.\nTugas:\n1. Buatkan rumus VLOOKUP untuk kolom D (Harga Jual) di sheet Transaksi agar aman dari error #N/A jika baris masih kosong (pakai IFERROR).\n2. Jelaskan langkah mengetiknya di HP secara singkat.",
                ],
            ],
            'checklist' => [
                'Berhasil membuat 1 Google Forms latihan dan menautkannya ke Google Sheets.',
                'Berhasil mempraktikkan minimal 4 dari 6 rumus wajib (SUM, AVERAGE, IF, COUNTIF, SUMIF, VLOOKUP) di HP.',
                'Memahami perbedaan pemisah argumen koma (,) vs titik koma (;) di Google Sheets HP.',
                'Mampu menyusun prompt AI dengan pola R-T-K-F dan menguji ulang kebenaran hasilnya.',
            ],
            'kuis' => [
                [
                    'id' => 'm2_q1',
                    'pertanyaan' => 'Pada aplikasi rekap kasir UMKM di Google Sheets, Anda ingin mengambil Harga Jual suatu produk secara otomatis dari sheet "Master" berdasarkan nama produk yang dipilih di form. Rumus yang PALING tepat digunakan adalah...',
                    'pilihan' => [
                        'A. =COUNTIF()',
                        'B. =VLOOKUP()',
                        'C. =AVERAGE()',
                        'D. =MIN()',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'VLOOKUP (Vertical Lookup) berfungsi mencari sebuah kunci (misal Nama Produk) pada tabel referensi/master secara vertikal lalu mengembalikan nilai dari kolom yang diinginkan (misal Harga Jual).',
                ],
                [
                    'id' => 'm2_q2',
                    'pertanyaan' => 'Dalam riset kesiapan pasca-SMA, kolom C (C2:C40) berisi pilihan siswa: "Kuliah", "Kerja", atau "Wirausaha". Rumus untuk menghitung BERAPA ORANG siswa yang memilih "Kerja" adalah...',
                    'pilihan' => [
                        'A. =SUM(C2:C40; "Kerja")',
                        'B. =SUMIF(C2:C40; "Kerja")',
                        'C. =COUNTIF(C2:C40; "Kerja")',
                        'D. =IF(C2:C40; "Kerja")',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'COUNTIF digunakan untuk menghitung jumlah sel (frekuensi/banyaknya orang) yang memenuhi satu kriteria tertentu, sedangkan SUMIF untuk menjumlahkan angka.',
                ],
                [
                    'id' => 'm2_q3',
                    'pertanyaan' => 'Mengapa dalam rumus =VLOOKUP(B2; Master!$A$2:$C$15; 3; FALSE) digunakan tanda dolar ($) pada $A$2:$C$15?',
                    'pilihan' => [
                        'A. Untuk mengubah format angka menjadi mata uang Dolar Amerika.',
                        'B. Untuk mengunci (absolut) rentang tabel referensi agar tidak bergeser saat rumus disalin ke baris bawah.',
                        'C. Agar rumus hanya bisa dibuka menggunakan komputer/laptop.',
                        'D. Sebagai penanda komentar agar dilewati oleh Google Sheets.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Referensi absolut ($) mengunci baris dan kolom tabel Master sehingga saat rumus di-autofill ke baris 3, 4, 5 dst., tabel pencariannya tetap A2:C15 dan tidak meleset.',
                ],
            ],
            'refleksi' => 'Jika lulusan SMA sudah lancar VLOOKUP, SUMIF, COUNTIF, dan IF, mereka sudah mengantongi separuh tiket lulus tes admin perkantoran maupun tugas olah data semester awal kuliah.',
        ],

        3 => [
            'id' => 3,
            'nomor' => '03',
            'tanggal' => '25 – 29 Januari 2027',
            'fase' => 'Pra-Ramadan',
            'fase_badge' => 'zl-badge-primary',
            'durasi' => '5 JP (Sesi A: 2 JP + Sesi B: 3 JP)',
            'judul' => 'Observasi Lapangan, Pengumpulan Data & Diagram Alir',
            'judul_singkat' => 'Observasi Data & Flowchart',
            'ringkasan' => 'Memanfaatkan minggu pra-Ramadan (energi prima & jam penuh) untuk turun ke lapangan mengambil data nyata dari UMKM atau menyebar survei kelas XII, memvisualisasikan alur sistem dalam Flowchart Canva, dan mulai mengisi Jurnal Aktivitas.',
            'keterkaitan_buku' => 'Observasi Lapangan (hal. 176), Keluaran 1 (Diagram Alir), Tabel 6.6–6.7 (Jurnal & Log Aktivitas)',
            'tujuan' => [
                'Memvalidasi instrumen wawancara UMKM atau kuesioner Google Forms sebelum dipakai di lapangan.',
                'Membuat Diagram Alir (Flowchart) proses kerja sistem secara logis menggunakan Canva di HP.',
                'Mengumpulkan data primer yang valid dan etis dari responden/pemilik UMKM.',
                'Mendokumentasikan kegiatan tim ke dalam Jurnal Kelompok & Log Aktivitas (Tabel 6.6–6.7).',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (90 Menit) • Finalisasi Instrumen & Pembuatan Flowchart',
                    'langkah' => [
                        'Guru mengecek draf Google Forms (kuesioner survei / form input kasir UMKM) setiap kelompok agar pertanyaannya terstruktur (pakai Pilihan Ganda/Dropdown untuk data kategori agar mudah di-COUNTIF/VLOOKUP!).',
                        'Presentasi Data (Desainer) memimpin pembuatan Diagram Alir (Flowchart) di Canva HP menggunakan simbol standar: Oval (Mulai/Selesai), Persegi Panjang (Proses), Belah Ketupat (Keputusan/IF), Panah (Alur).',
                        'Simulasi singkat etika wawancara/survei: memperkenalkan diri dengan sopan, meminta izin, menjaga privasi responden.',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (135 Menit) • Aksi Pengumpulan Data Nyata & Jurnal Pertama',
                    'langkah' => [
                        'Sub-Tema A (UMKM): wawancara pemilik kantin/UMKM sekitar, catat minimal 8–15 jenis produk beserta harga modal/jual, dan ambil foto dokumentasi izin usaha.',
                        'Sub-Tema B (Riset Kuliah/Kerja): sebarkan link/QR Code Google Forms ke teman kelas XII SMAN 4 (target minimal 25–30 responden valid) + kumpulkan 10 data referensi jurusan/beasiswa/lowongan resmi.',
                        'Setiap anggota wajib mencatat kontribusinya hari ini pada Tabel 6.6 & 6.7 (Jurnal Aktivitas) di LKPD Digital.',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Desain Data Bersih Sejak dari Input (Anti Data Berantakan)',
                    'deskripsi' => 'Kesalahan terbesar pemula saat membuat Google Forms adalah memakai "Jawaban Singkat" untuk semua pertanyaan. Akibatnya responden mengetik "kuliah", "Kuliah ", "Mau kuliah" sehingga rumus COUNTIF gagal menghitung!',
                    'poin' => [
                        'Untuk kategori tetap (Nama Produk, Pilihan Jalur, Kelas): WAJIB pakai Dropdown atau Pilihan Ganda.',
                        'Untuk angka (Jumlah Beli, Skor Kesiapan 1–5): aktifkan Validasi Respons → Angka.',
                        'Hindari mengumpulkan data sensitif yang tidak perlu (seperti NIK, alamat rumah detail, atau password).',
                    ],
                ],
                [
                    'judul' => '2. Membaca & Membuat Diagram Alir (Flowchart)',
                    'deskripsi' => 'Flowchart melatih Berpikir Komputasional (dekomposisi & algoritma): memecah proses nyata yang rumit menjadi langkah-langkah logis yang bisa diterjemahkan ke sistem digital.',
                    'poin' => [
                        'Oval (Terminator): titik Mulai dan Selesai.',
                        'Jajar Genjang (Input/Output): pelanggan pesan / responden isi Google Forms / tampil laporan.',
                        'Persegi Panjang (Proses): hitung harga dengan VLOOKUP / simpan data ke Sheets.',
                        'Belah Ketupat (Decision/Keputusan): Apakah stok tersedia? / Apakah skor >= 75? (Ya / Tidak).',
                    ],
                ],
            ],
            'tips_hp' => [
                'Di Google Forms (buka lewat browser Chrome HP → menu titik tiga → boleh aktifkan "Situs desktop" jika ingin pengaturan lengkap, atau langsung pakai tampilan mobile yang sudah responsif).',
                'Di Canva HP: cari template "Flowchart" atau "Diagram Alir", lalu ganti teks & warna agar cepat rapi tanpa menggambar panah dari nol.',
                'Bagikan Google Forms dengan fitur "Perpendek URL" (Shorten URL) atau jadikan QR Code gratis agar teman kelas XII tinggal scan.',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Alur Flowchart & Data — Sub-Tema A (UMKM)',
                    'isi' => 'Alur: Mulai → Pembeli memesan → Kasir input pesanan di Google Forms HP → Data masuk otomatis ke Sheets → VLOOKUP ambil harga modal & jual → Hitung Total & Laba → Update Dashboard Harian → Selesai. Catat minimal 10 produk + 15 simulasi/data transaksi nyata.',
                ],
                'karier' => [
                    'judul' => 'Alur Flowchart & Data — Sub-Tema B (Riset Kuliah/Kerja)',
                    'isi' => 'Alur: Mulai → Siswa XII isi kuesioner Google Forms → Data masuk otomatis ke Sheets → Cek pilihan jalur (Decision: Kuliah / Kerja / Wirausaha?) → Rekap COUNTIF & rata-rata kesiapan → Cocokkan dengan Database Referensi → Tampil Dashboard & Infografis → Selesai.',
                ],
            ],
            'copy_blocks' => [
                [
                    'label' => 'Contoh Pesan Sopan Sebar Survei / Izin Wawancara UMKM (WhatsApp)',
                    'bahasa' => 'pesan-izin.txt',
                    'isi' => "Assalamu'alaikum / Selamat pagi Bapak/Ibu/Teman-teman.\nPerkenalkan, kami dari Kelompok [No] Kelas XII-[Kelas] SMA Negeri 4 Tasikmalaya.\nKami sedang melaksanakan proyek mata pelajaran Informatika (Praktik Lintas Bidang) tentang [Digitalisasi Pencatatan UMKM / Pemetaan Kesiapan Kuliah & Kerja Siswa XII].\nMohon kesediaannya meluangkan waktu 2 menit untuk [wawancara singkat / mengisi kuesioner berikut]:\n[Tempel Link Google Forms]\nData hanya digunakan untuk keperluan pembelajaran sekolah dan kerahasiaan responden dijaga. Terima kasih banyak!",
                ],
            ],
            'checklist' => [
                'Google Forms sudah dicek guru dan memakai Dropdown/Pilihan Ganda untuk kolom kategori.',
                'Diagram Alir (Flowchart) proyek selesai dibuat di Canva dan disimpan di folder Drive.',
                'Data lapangan terkumpul (UMKM: daftar produk + transaksi; Riset: min. 25 responden + data referensi).',
                'Jurnal Kelompok & Log Aktivitas (Tabel 6.6–6.7) minggu ke-3 telah diisi seluruh anggota.',
            ],
            'kuis' => [
                [
                    'id' => 'm3_q1',
                    'pertanyaan' => 'Agar rumus COUNTIF atau VLOOKUP di Google Sheets tidak gagal gara-gara perbedaan penulisan huruf/typo dari pengisi form, jenis pertanyaan Google Forms yang PALING disarankan untuk kolom kategori (seperti Nama Produk atau Pilihan Jalur) adalah...',
                    'pilihan' => [
                        'A. Paragraf panjang',
                        'B. Jawaban singkat tanpa validasi',
                        'C. Pilihan Ganda atau Dropdown',
                        'D. Upload file gambar',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Pilihan Ganda atau Dropdown menyeragamkan teks input sehingga 100% cocok dengan kunci pencarian pada VLOOKUP maupun kriteria pada COUNTIF/SUMIF.',
                ],
                [
                    'id' => 'm3_q2',
                    'pertanyaan' => 'Pada Diagram Alir (Flowchart), simbol Belah Ketupat (Diamond) digunakan untuk menyatakan...',
                    'pilihan' => [
                        'A. Titik awal dan akhir program.',
                        'B. Pengambilan keputusan/percabangan kondisi (Ya/Tidak).',
                        'C. Penyimpanan dokumen cetak.',
                        'D. Judul halaman infografis.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Simbol Belah Ketupat merepresentasikan percabangan logika (Decision / IF) yang memiliki minimal dua jalur keluaran, misalnya Ya dan Tidak.',
                ],
                [
                    'id' => 'm3_q3',
                    'pertanyaan' => 'Tindakan manakah yang menunjukkan etika pengumpulan data (Dampak Sosial Informatika) yang BENAR saat melakukan survei sekolah?',
                    'pilihan' => [
                        'A. Meminta nomor KTP/NIK dan password email responden agar terlihat resmi.',
                        'B. Menyebarkan jawaban pribadi responden lengkap dengan nama aslinya di media sosial.',
                        'C. Menjelaskan tujuan survei secara transparan, hanya meminta data yang relevan, dan menyajikan hasil dalam bentuk agregat/statistik.',
                        'D. Mengisi kuesioner sendiri sebanyak 30 kali agar cepat selesai.',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Prinsip privasi & integritas data mengharuskan pengumpulan data yang minimal/relevan, transparan, jujur (bukan data fiktif), dan tidak membocorkan identitas sensitif responden.',
                ],
            ],
            'refleksi' => 'Data yang bersih sejak pintu masuk (Google Forms) akan menghemat 80% waktu kerja saat analisis di Google Sheets!',
        ],

        4 => [
            'id' => 4,
            'nomor' => '04',
            'tanggal' => '1 – 5 Februari 2027',
            'fase' => 'Pra-Ramadan',
            'fase_badge' => 'zl-badge-primary',
            'durasi' => '5 JP (Sesi A: 2 JP + Sesi B: 3 JP)',
            'judul' => 'Studio Bangun Prototipe Aplikasi Database (Target Sebelum Libur Puasa)',
            'judul_singkat' => 'Prototipe Aplikasi Database',
            'ringkasan' => 'Puncak fase Pra-Ramadan! Membangun prototipe aplikasi berbasis database 3-sheet (Master Data, Respon Forms, dan Dashboard Kalkulator Otomatis) di Google Sheets HP, lalu menguji alur input sampai grafik bergerak otomatis sebelum Libur Awal Ramadan (8–12 Feb).',
            'keterkaitan_buku' => 'Keluaran 4 Proyek A & B (Prototipe Aplikasi Penghitung Berbasis Database, hal. 178 & 180)',
            'tujuan' => [
                'Membangun arsitektur 3 sheet terintegrasi di Google Sheets: Master_Data, Form_Responses, dan Dashboard.',
                'Menghubungkan Google Forms langsung ke Google Sheets sehingga setiap input baru otomatis terhitung.',
                'Mengatasi pesan error umum Spreadsheet (#N/A, #DIV/0!, #VALUE!) dengan IFERROR dan validasi rumus.',
                'Menyelesaikan minimal 85–100% prototipe fungsional sebelum memasuki Libur Awal Ramadan.',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (90 Menit) • Arsitektur 3 Sheet & Anti-Error (IFERROR)',
                    'langkah' => [
                        'Guru membedah arsitektur standar aplikasi Spreadsheet: Tab 1 (Master_Data), Tab 2 (Form_Responses — otomatis dari Google Forms), Tab 3 (Dashboard & Kalkulator Otomatis).',
                        'Mempelajari cara membungkus rumus dengan =IFERROR(...; 0) atau =IF(B2=""; ""; ...) agar baris yang belum terisi tetap bersih tanpa tulisan #N/A.',
                        'Pembuat Prototipe & Analisa Data menyusun kerangka 3 sheet pada file utama di folder Drive tim.',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (135 Menit) • Studio Coding Rumus & Uji Coba Live di HP',
                    'langkah' => [
                        'Bangun seluruh rumus penghitung otomatis pada Sheet 2/3 sesuai sub-tema (UMKM: Omzet, Modal, Laba Bersih, Produk Terlaris; Riset: Rekap Jalur, Rata-rata Kesiapan, Pemetaan Kendala, Skor Rekomendasi).',
                        'Tambahkan minimal 2 grafik otomatis pada Sheet Dashboard (misal Grafik Batang & Pie Chart).',
                        'Uji coba live (End-to-End Test): kirim 2 input baru lewat Google Forms di HP → cek apakah angka total & grafik di Dashboard otomatis berubah!',
                        'Coaching clinic bersama guru untuk memperbaiki bug rumus + update Jurnal Aktivitas (Tabel 6.6–6.7).',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Arsitektur 3-Sheet Standar Industri (No-Code Database)',
                    'deskripsi' => 'Jangan mencampur data master, data transaksi mentah, dan tampilan laporan di satu sheet yang sama. Memisahkan ketiganya membuat sistem rapi, aman, dan mudah dikembangkan.',
                    'poin' => [
                        'Sheet 1 (Master_Data): tabel referensi tetap (daftar produk & harga, atau daftar jurusan/karier & syarat).',
                        'Sheet 2 (Form_Responses): data mentah yang masuk otomatis dari Google Forms — jangan mengetik manual di area respons, cukup tambah kolom hitung di sebelah kanannya.',
                        'Sheet 3 (Dashboard): ringkasan angka KPI (Total Omzet/Responden, Laba, Persentase) + Grafik bersih untuk dibaca pemilik UMKM atau guru.',
                    ],
                ],
                [
                    'judul' => '2. Debugging Error Umum Google Sheets',
                    'deskripsi' => 'Menemukan error di rumus bukan tanda gagal, melainkan bagian normal dari pengembangan sistem. Kenali arti 4 error paling sering muncul:',
                    'poin' => [
                        '#N/A → Data yang dicari VLOOKUP tidak ditemukan (cek spasi ekstra atau beda ejaan dengan Master_Data).',
                        '#DIV/0! → Terjadi pembagian dengan angka nol (bungkus dengan IFERROR(..., 0)).',
                        '#VALUE! → Salah tipe data, misalnya mengalikan angka dengan teks ("Rp 15.000" diketik manual sebagai teks, bukan angka 15000 diformat Rupiah).',
                        '#ERROR! → Kesalahan sintaks rumus (paling sering salah pemisah koma vs titik koma di HP!).',
                    ],
                ],
            ],
            'tips_hp' => [
                'PENTING: Saat memasukkan harga (misal 15000) di Google Sheets HP, ketik angkanya saja tanpa tulisan "Rp" dan tanpa titik! Lalu format selnya lewat ikon "A" (Format) → Sel → Format Angka → Mata Uang (IDR/Rupiah).',
                'Gunakan =IFERROR(VLOOKUP(...); "") supaya baris kosong tidak penuh tulisan #N/A yang mengganggu pemandangan.',
                'Untuk melihat keseluruhan Dashboard di layar HP, putar HP ke mode Landscape (miring) atau cubit layar (pinch-to-zoom out).',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Blueprint 3-Sheet — Sub-Tema A (Prototipe Kasir & Laba UMKM)',
                    'isi' => 'Sheet 1 "Master": Produk | Modal | Harga Jual. Sheet 2 "Transaksi": Timestamp | Produk (dari Form) | Qty (dari Form) | Harga Jual (=IFERROR(VLOOKUP...)) | Omzet (=Qty*HargaJual) | Laba (=(HargaJual-Modal)*Qty). Sheet 3 "Dashboard": Total Transaksi (=COUNTA), Total Omzet (=SUM), Total Laba (=SUM), Rekap per Produk (=SUMIF) + Grafik Produk Terlaris.',
                ],
                'karier' => [
                    'judul' => 'Blueprint 3-Sheet — Sub-Tema B (Prototipe Pemetaan Kuliah/Kerja)',
                    'isi' => 'Sheet 1 "Referensi": Jalur/Jurusan | Syarat Utama | Estimasi Biaya/Gaji | Sumber Resmi. Sheet 2 "Respon": Timestamp | Kelas | Minat Utama | Kendala | Skor Kesiapan (1–5) | Kategori (=IF(E2>=4;"Siap";"Perlu Bimbingan")). Sheet 3 "Dashboard": Jumlah Responden (=COUNTA), Rekap Jalur (=COUNTIF), Rata-rata Kesiapan (=AVERAGE), Rekap Kendala Terbesar + Grafik Lingkaran & Batang.',
                ],
            ],
            'has_sheets_simulator' => true,
            'copy_blocks' => [
                [
                    'label' => 'Rumus Anti-Error Siap Salin untuk Sheet 2 & Dashboard',
                    'bahasa' => 'rumus-prototipe.txt',
                    'isi' => "// Rumus aman VLOOKUP di baris transaksi (tidak muncul #N/A jika kosong)\n=IF(B2=\"\"; \"\"; IFERROR(VLOOKUP(B2; Master!\$A\$2:\$C\$25; 3; FALSE); \"Cek Master\"))\n\n// Rumus Hitung Laba per Transaksi UMKM\n=IF(B2=\"\"; \"\"; (D2 - IFERROR(VLOOKUP(B2; Master!\$A\$2:\$C\$25; 2; FALSE); 0)) * C2)\n\n// Rumus Persentase Aman dari #DIV/0! di Dashboard Riset\n=IFERROR(COUNTIF(Respon!\$C\$2:\$C\$100; \"Kuliah\") / COUNTA(Respon!\$C\$2:\$C\$100); 0)",
                ],
            ],
            'checklist' => [
                'Google Forms sudah terhubung ke Sheet 2 (Form_Responses) dan diuji dengan input baru dari HP.',
                'Sheet 1 (Master_Data) dan Sheet 3 (Dashboard) sudah terisi rumus otomatis tanpa error #N/A atau #VALUE!.',
                'Minimal 2 grafik visual otomatis tampil rapi di Sheet Dashboard.',
                'Link prototipe Google Sheets (akses Viewer) sudah dicatat di LKPD Digital sebelum Libur Awal Ramadan.',
            ],
            'kuis' => [
                [
                    'id' => 'm4_q1',
                    'pertanyaan' => 'Seorang siswa mengetik "Rp 15.000" secara manual beserta huruf "Rp" di sel harga, lalu mengalikannya dengan jumlah beli (=C2*D2). Hasil yang muncul adalah error #VALUE!. Apa penyebab dan solusinya?',
                    'pilihan' => [
                        'A. Karena Google Sheets tidak bisa mengalikan angka ribuan; solusinya dibagi 1000.',
                        'B. Karena teks "Rp" membuat sel dibaca sebagai string (teks) bukan angka; solusinya ketik angka murni 15000 lalu gunakan fitur Format Angka Mata Uang.',
                        'C. Karena belum memakai rumus VLOOKUP; solusinya ganti perkalian dengan VLOOKUP.',
                        'D. Karena ukuran layar HP terlalu kecil; solusinya ganti ke mode gelap.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Spreadsheet tidak dapat melakukan operasi matematika pada teks. Nilai uang harus diketik sebagai angka murni (15000), sementara simbol "Rp" ditampilkan melalui Format Mata Uang.',
                ],
                [
                    'id' => 'm4_q2',
                    'pertanyaan' => 'Fungsi utama membungkus rumus pencarian dengan =IFERROR(VLOOKUP(...); 0) pada Dashboard proyek adalah...',
                    'pilihan' => [
                        'A. Menghapus seluruh data yang salah secara permanen.',
                        'B. Mengganti tampilan pesan error seperti #N/A atau #DIV/0! dengan nilai cadangan (misal 0 atau kosong) agar dashboard tetap rapi dan total tidak ikut error.',
                        'C. Mempercepat koneksi internet HP saat membuka Google Drive.',
                        'D. Mengubah huruf kecil menjadi huruf besar otomatis.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'IFERROR menangkap error pada rumus sehingga sel menampilkan nilai fallback yang bersih dan tidak merusak perhitungan SUM/AVERAGE di sel ringkasan.',
                ],
                [
                    'id' => 'm4_q3',
                    'pertanyaan' => 'Mengapa dalam perancangan prototipe database Google Sheets, tabel Master Produk/Referensi sebaiknya dipisahkan dari tabel Transaksi/Respon Forms?',
                    'pilihan' => [
                        'A. Supaya jumlah file di Google Drive menjadi semakin banyak.',
                        'B. Agar perubahan data master (misal kenaikan harga 1 produk) cukup diubah di 1 tempat dan data respons form tidak tercampur berantakan.',
                        'C. Karena Google Sheets hanya mengizinkan maksimal 3 kolom per sheet.',
                        'D. Agar anggota kelompok lain tidak bisa melihat data master.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Pemisahan Master Data dan Data Transaksi adalah prinsip dasar basis data relasional (normalisasi): mencegah duplikasi dan memudahkan pembaruan data.',
                ],
            ],
            'refleksi' => 'Hebat! Sebelum libur awal Ramadan, tim Anda sudah memiliki sistem database & kalkulator otomatis yang benar-benar bekerja di dunia nyata.',
        ],

        5 => [
            'id' => 5,
            'nomor' => '05',
            'tanggal' => '15 – 19 Februari 2027',
            'fase' => 'Ramadan (Minggu 1)',
            'fase_badge' => 'zl-badge-success',
            'durasi' => '5 JP Penyesuaian Ramadan (2 JP + 3 JP)',
            'judul' => 'Analisis Data, Prediksi Masa Depan, Infografis & Laporan',
            'judul_singkat' => 'Analisis, Infografis & Laporan',
            'ringkasan' => 'Memasuki bulan Ramadan dengan aktivitas dalam kelas yang lebih tenang dan kreatif: membaca makna data, berdiskusi prediksi masa depan (Tabel 6.5) dengan bantuan AI secara kritis, mendesain Poster Infografis & Web Mini (Canva), serta menyusun Laporan Akhir (Google Docs).',
            'keterkaitan_buku' => 'Tabel 6.5 (Ayo Berdiskusi: Prediksi Masa Depan), Keluaran 2 & 3 (Infografis & Laporan, hal. 188–191)',
            'tujuan' => [
                'Menganalisis temuan utama dari Dashboard Google Sheets dan menyusun prediksi/rekomendasi berbasis data (Tabel 6.5).',
                'Membuat 1 Poster Infografis yang informatif dan mudah dibaca (bukan penuh teks) menggunakan Canva di HP.',
                'Memublikasikan ringkasan hasil proyek ke Canva Website atau Blogspot gratis (Tabel 6.8 hal. 192).',
                'Menyusun Laporan Proyek kolaboratif di Google Docs yang memuat 9 poin minimal sesuai buku paket (hal. 190–191).',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (Padat Ramadan) • Diskusi Prediksi Data (Tabel 6.5) & Bedah Laporan',
                    'langkah' => [
                        'Aktivitas Tabel 6.5 (Ayo Berdiskusi): kelompok membaca grafik Dashboard mereka, lalu menjawab: "Apa yang akan terjadi 6 bulan–1 tahun ke depan jika masalah UMKM / kesenjangan kesiapan siswa ini tidak ditangani? Solusi apa yang direkomendasikan?"',
                        'Kelompok boleh memanfaatkan AI untuk brainstorming rekomendasi, namun WAJIB memeriksa kecocokannya dengan data lapangan mereka sendiri dan menulis catatan transparansi penggunaan AI.',
                        'Guru membedah struktur 9 poin Laporan Akhir (hal. 190–191) agar penulisan dibagi rata di Google Docs (Ketua, Pencari Data, Analisa Data, Pembuat Prototipe, Presentasi Data masing-masing menulis bagiannya!).',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (Padat Ramadan) • Studio Infografis Canva, Web Mini & Draf Laporan',
                    'langkah' => [
                        'Desainer & tim membuat 1 Poster Infografis di Canva HP (berisi: Judul, 3 angka/grafik kunci dari Sheets, masalah & solusi, QR Code/link prototipe).',
                        'Publikasi karya online (sesuai Tabel 6.8 hal. 192): buat 1 halaman Canva Website gratis (atau Blogspot) yang menampilkan infografis, penjelasan proyek, dan link prototipe.',
                        'Seluruh anggota mengetik bagian masing-masing pada Laporan Akhir di Google Docs HP + menempel screenshot Dashboard & Flowchart.',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Prinsip Desain Infografis & Slide yang Efektif',
                    'deskripsi' => 'Infografis bukan paragraf laporan yang dipindahkan ke poster. Pembaca hanya butuh 5 detik untuk menangkap pesan utamanya.',
                    'poin' => [
                        'Aturan 1 Angka Besar (Big Number): tonjolkan 2–3 temuan utama, misalnya "68% Siswa XII Belum Punya Strategi SNBT" atau "Margin Laba Es Kopi 42%".',
                        'Gunakan maksimal 2–3 warna selaras dan 2 jenis huruf agar tidak pusing dibaca.',
                        'Tempel grafik langsung dari Google Sheets (screenshot rapi/ekspor gambar) supaya berbasis data nyata.',
                    ],
                ],
                [
                    'judul' => '2. Struktur 9 Poin Laporan Proyek (Hal. 190–191 Buku Paket)',
                    'deskripsi' => 'Melatih struktur penulisan laporan resmi untuk dunia kerja maupun makalah kuliah. Bagi pengerjaannya secara paralel di Google Docs:',
                    'poin' => [
                        'Bagian 1–3: Deskripsi umum proyek, Data yang diperoleh, dan Cara menganalisis data (rumus Sheets).',
                        'Bagian 4–6: Temuan masalah & solusi di lapangan, Proses desain prototipe, dan Rencana tindak lanjut.',
                        'Bagian 7–9: Screenshot/desain prototipe aplikasi, Saran, dan Lampiran (Jurnal, Asesmen, Refleksi, serta catatan transparansi penggunaan AI).',
                    ],
                ],
            ],
            'tips_hp' => [
                'Di Canva HP, untuk membuat Website Mini gratis: pilih desain "Situs Web" (Website) → pilih template "Portofolio" atau "Bisnis" → edit 3–4 seksi saja → tap "Publikasikan Situs Web" pakai domain gratis my.canva.site!',
                'Di Google Docs HP, gunakan Heading 1 & Heading 2 (ikon "A" → Paragraf → Gaya) supaya struktur bab laporan konsisten dan rapi saat diekspor ke PDF.',
                'Jangan lupa cantumkan 1 kotak kecil "Transparansi Penggunaan AI" di laporan (bagian mana yang dibantu AI dan bagaimana tim memverifikasinya).',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Output Minggu 5 — Sub-Tema A (UMKM)',
                    'isi' => 'Infografis berisi profil UMKM, grafik produk terlaris & estimasi laba bulanan, serta strategi promosi. Canva Website bisa langsung dijadikan "Katalog Menu / Profil Online Gratis" untuk diberikan kepada pemilik UMKM!',
                ],
                'karier' => [
                    'judul' => 'Output Minggu 5 — Sub-Tema B (Riset Kuliah/Kerja)',
                    'isi' => 'Infografis bertajuk "Peta Minat & Panduan Kesiapan Pasca-SMA SMAN 4" lengkap dengan persentase jalur kuliah/kerja/wirausaha, kendala utama, dan 5 tips praktis + link database beasiswa/karier.',
                ],
            ],
            'copy_blocks' => [
                [
                    'label' => 'Prompt AI untuk Membantu Analisis Tren & Rekomendasi (Tabel 6.5)',
                    'bahasa' => 'prompt-analisis-data.txt',
                    'isi' => "Saya siswa kelas XII SMA Negeri 4 Tasikmalaya yang sedang mengerjakan laporan analisis data proyek [UMKM / Riset Kesiapan Pasca-SMA].\nBerikut ringkasan data NYATA yang kami kumpulkan:\n- [Tulis 3-4 angka hasil olahan Google Sheets Anda di sini]\nTugas:\n1. Berikan 3 sudut pandang prediksi apa yang mungkin terjadi 1 tahun ke depan berdasarkan data di atas.\n2. Berikan 3 rekomendasi solusi praktis yang realistis dan murah.\nAturan: Jangan mengarang angka baru di luar data yang saya berikan.",
                ],
            ],
            'checklist' => [
                'Hasil diskusi prediksi masa depan (Tabel 6.5) sudah dirumuskan berdasarkan data nyata.',
                'Poster Infografis selesai dibuat di Canva dan diekspor sebagai PNG/PDF.',
                'Halaman publikasi online (Canva Website atau Blogspot) sudah aktif dan link-nya bisa dibuka.',
                'Draf 9 poin Laporan Proyek (Google Docs) sudah terisi minimal 85% dan dibagi rata antar anggota.',
            ],
            'kuis' => [
                [
                    'id' => 'm5_q1',
                    'pertanyaan' => 'Saat menggunakan AI untuk membantu menyusun rekomendasi pada Tabel 6.5 (Prediksi Masa Depan), sikap literasi AI yang PALING benar dan etis adalah...',
                    'pilihan' => [
                        'A. Menyalin mentah seluruh teks AI termasuk angka statistik buatan AI tanpa mengecek data lapangan.',
                        'B. Memasukkan data nyata hasil survei/observasi sendiri ke prompt, memverifikasi logika rekomendasinya, menyunting bahasa sendiri, dan mencatat transparansi penggunaan AI.',
                        'C. Mengaku kepada guru bahwa 100% dikerjakan tanpa alat digital apa pun padahal menggunakan AI.',
                        'D. Meminta AI mengarang 30 data responden baru agar grafiknya terlihat bagus.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Literasi AI yang etis mengutamakan data nyata, verifikasi kritis (anti-halusinasi), orisinalitas penyuntingan, dan kejujuran akademik (transparansi AI).',
                ],
                [
                    'id' => 'm5_q2',
                    'pertanyaan' => 'Ciri utama Poster Infografis yang efektif untuk dipajang di mading sekolah atau dipresentasikan ke pemilik UMKM adalah...',
                    'pilihan' => [
                        'A. Memuat 10 paragraf teks panjang berukuran huruf sangat kecil agar semua isi laporan masuk.',
                        'B. Menggunakan 8 warna neon berbeda dan 6 jenis font agar terlihat ramai.',
                        'C. Menonjolkan angka/grafik temuan utama secara visual, teks ringkas terstruktur, hierarki jelas, dan kontras warna mudah dibaca.',
                        'D. Tidak mencantumkan data atau sumber sama sekali.',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Infografis bertujuan menyampaikan intisari data secara cepat melalui visualisasi grafik, angka kunci (big numbers), dan teks padat.',
                ],
                [
                    'id' => 'm5_q3',
                    'pertanyaan' => 'Sesuai halaman 190–191 Buku Paket Informatika Kelas XII, manakah yang TERMASUK komponen wajib dalam Laporan Proyek PLB?',
                    'pilihan' => [
                        'A. Hanya biodata anggota dan foto sampul tanpa data.',
                        'B. Deskripsi proyek, data & cara analisis, temuan masalah & solusi, desain prototipe, saran, serta lampiran jurnal & asesmen.',
                        'C. Hanya kode bahasa C++ tanpa penjelasan manfaat.',
                        'D. Daftar harga seluruh komputer di laboratorium sekolah.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Buku paket merinci 9 komponen minimal laporan mulai dari deskripsi umum, data & analisis, temuan masalah-solusi, desain prototipe, rencana tindak lanjut, saran, hingga lampiran jurnal & asesmen.',
                ],
            ],
            'refleksi' => 'Angka di tabel hanya bermakna jika Anda mampu menceritakannya menjadi wawasan dan solusi yang dipahami orang lain.',
        ],

        6 => [
            'id' => 6,
            'nomor' => '06',
            'tanggal' => '22 – 26 Februari 2027',
            'fase' => 'Ramadan (Minggu 2)',
            'fase_badge' => 'zl-badge-success',
            'durasi' => '5 JP Penyesuaian Ramadan (2 JP + 3 JP)',
            'judul' => 'Demo Proyek, Presentasi & Asesmen Refleksi Bab 6',
            'judul_singkat' => 'Demo Proyek & Asesmen Bab 6',
            'ringkasan' => 'Panggung unjuk karya! Setiap kelompok mempresentasikan hasil proyek (simulasi pitching kerja / seminar kuliah), mendemokan langsung prototipe Google Forms + Sheets, lalu menuntaskan seluruh Asesmen & Refleksi Bab 6 (Tabel 6.9–6.13).',
            'keterkaitan_buku' => 'Tabel 6.8 (Presentasi Hasil Proyek), Sub-bab J: Tabel 6.9–6.13 (Asesmen Kelompok, Pribadi, Teman & Refleksi)',
            'tujuan' => [
                'Menyampaikan presentasi proyek secara runtut, percaya diri, dan berbasis data dalam durasi 5–7 menit.',
                'Mendemokan secara langsung alur kerja prototipe Google Forms + Google Sheets tanpa error di depan kelas.',
                'Memberikan penilaian teman sebaya (peer assessment) secara objektif, santun, dan konstruktif (Tabel 6.11).',
                'Merefleksikan keterkaitan proyek dengan 7 elemen Informatika (BK, TIK, SK, JKI, AD, AP, DSI) pada Tabel 6.13.',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (Padat Ramadan) • Demo & Presentasi Kelompok (Gelombang 1)',
                    'langkah' => [
                        'Finalisasi 5 slide inti presentasi di Canva (1. Masalah, 2. Data & Flowchart, 3. Demo Live Prototipe, 4. Temuan & Infografis, 5. Manfaat & Rencana Lanjut).',
                        'Presentasi Gelombang 1 (3–4 kelompok, @5–7 menit + 2 menit tanya jawab).',
                        'Audiens mencatat pertanyaan atau masukan konstruktif untuk kelompok penyaji.',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (Padat Ramadan) • Demo Gelombang 2 & Asesmen Lengkap (Tabel 6.9–6.13)',
                    'langkah' => [
                        'Presentasi Gelombang 2 (sisa kelompok) + apresiasi karya terbaik (Prototipe Paling Rapi, Infografis Terbaik, Presentasi Paling Komunikatif).',
                        'Seluruh siswa membuka halaman LKPD Digital di HP untuk melengkapi Tabel 6.9 (Asesmen Kelompok), Tabel 6.10 (Asesmen Pribadi), Tabel 6.11 (Asesmen Teman), dan Tabel 6.12–6.13 (Refleksi & Keterkaitan Elemen Informatika).',
                        'Cetak / Simpan PDF LKPD & Laporan Akhir, lalu unggah ke folder Google Drive pengumpulan guru.',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Rumus Presentasi 5 Menit Ala Pitching Kerja & Seminar Kuliah',
                    'deskripsi' => 'Jangan membaca seluruh teks di slide! Presentasi yang memukau menggunakan struktur cerita singkat (Problem → Solution → Demo → Impact):',
                    'poin' => [
                        'Menit 1 (Masalah): Ceritakan masalah nyata UMKM atau kendala siswa XII yang ditemukan.',
                        'Menit 2–3 (Demo Live): Tunjukkan input 1 data di Google Forms → langsung perlihatkan angka & grafik di Google Sheets bergerak otomatis!',
                        'Menit 4 (Wawasan Data): Bacakan 2 temuan utama dari infografis & prediksi Tabel 6.5.',
                        'Menit 5 (Penutup): Jelaskan manfaat nyata proyek & kontribusi tiap anggota tim.',
                    ],
                ],
                [
                    'judul' => '2. Keterkaitan Proyek dengan 7 Elemen Informatika (Tabel 6.13)',
                    'deskripsi' => 'Pada Tabel 6.13 (hal. 197–198), siswa diminta merangkum bagaimana proyek ini menyatukan seluruh ilmu Informatika dari kelas X–XII:',
                    'poin' => [
                        'BK (Berpikir Komputasional): Dekomposisi masalah & Flowchart sistem.',
                        'TIK: Integrasi Google Docs, Sheets, Forms, Canva, dan kolaborasi cloud.',
                        'SK & JKI: Penggunaan perangkat smartphone & jaringan internet/cloud untuk akses real-time.',
                        'AD & AP: Pengolahan data rumus (VLOOKUP, SUMIF, IF, COUNTIF) dan logika otomatisasi.',
                        'DSI (Dampak Sosial Informatika): Privasi responden, etika penggunaan AI, dan manfaat ekonomi bagi UMKM/siswa.',
                    ],
                ],
            ],
            'tips_hp' => [
                'Jika proyektor/layar kelas mendukung casting atau link, cukup kirim link presentasi Canva & link Google Sheets ke laptop guru sebelum giliran maju agar tidak repot pindah kabel.',
                'Untuk mengunduh LKPD Digital dari situs ini menjadi PDF di HP: buka menu LKPD → pastikan semua kolom sudah terisi → klik "Cetak / Simpan PDF" → pilih "Simpan sebagai PDF".',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Fokus Demo — Sub-Tema A (UMKM)',
                    'isi' => 'Demo paling mengesankan: minta 1 teman/guru menyebutkan 1 pesanan (misal "2 Es Kopi Susu"), input langsung lewat Form HP, lalu tunjukkan omzet dan laba bersih hari ini langsung naik otomatis di Dashboard!',
                ],
                'karier' => [
                    'judul' => 'Fokus Demo — Sub-Tema B (Riset Kuliah/Kerja)',
                    'isi' => 'Tunjukkan hasil persentase minat teman-teman kelas XII SMAN 4 (berapa % kuliah, kerja, wirausaha), soroti kendala terbesar mereka, lalu demokan fitur cek rekomendasi/database beasiswa & syarat karier di Sheets.',
                ],
            ],
            'copy_blocks' => [
                [
                    'label' => 'Struktur 5 Slide Presentasi Anti-Bosan',
                    'bahasa' => 'kerangka-slide.txt',
                    'isi' => "Slide 1: Judul Proyek, Nama Kelompok & 5 Peran Tim\nSlide 2: Masalah Nyata di Lapangan & Diagram Alir (Flowchart)\nSlide 3: Demo Live Prototipe (Link Google Forms + Sheets)\nSlide 4: 3 Angka Temuan Kunci, Grafik & Prediksi Masa Depan (Tabel 6.5)\nSlide 5: Infografis, Link Website Mini & Manfaat bagi UMKM/Siswa XII",
                ],
            ],
            'checklist' => [
                'Slide presentasi (maks. 5–7 slide ringkas) dan demo prototipe siap ditampilkan.',
                'Kelompok telah melakukan presentasi dan demo proyek di depan kelas.',
                'Tabel 6.9, 6.10, 6.11, 6.12, dan 6.13 di LKPD Digital telah terisi lengkap dan disimpan ke PDF.',
                'Laporan Akhir (Google Docs → PDF) dan link Website/Blog telah dikumpulkan ke guru.',
            ],
            'kuis' => [
                [
                    'id' => 'm6_q1',
                    'pertanyaan' => 'Saat melakukan Asesmen Teman Satu Kelompok (Tabel 6.11 hal. 195), contoh penilaian kualitatif yang santun, objektif, dan membangun adalah...',
                    'pilihan' => [
                        'A. "Dia malas dan tidak berguna sama sekali di kelompok."',
                        'B. "Sangat bagus semua tanpa ada kekurangan sedikit pun" (hanya karena teman dekat).',
                        'C. "Aktif saat wawancara lapangan dan komunikatif saat diskusi, namun perlu lebih disiplin mencatat progres ke Jurnal Aktivitas tepat waktu."',
                        'D. Tidak mengisi tabel penilaian karena merasa tidak enak.',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Umpan balik konstruktif menyebutkan kekuatan nyata sekaligus area perbaikan spesifik secara santun dan objektif, persis prinsip evaluasi kinerja di dunia kerja.',
                ],
                [
                    'id' => 'm6_q2',
                    'pertanyaan' => 'Pada Tabel 6.13 (Refleksi Keterkaitan Elemen Informatika), penerapan rumus IF, VLOOKUP, SUMIF, dan pembuatan grafik dari data survei paling erat kaitannya dengan elemen...',
                    'pilihan' => [
                        'A. Analisis Data (AD) dan Algoritma & Pemrograman (AP)',
                        'B. Sistem Komputer (SK) saja',
                        'C. Jaringan Komputer (JKI) saja',
                        'D. Tidak berkaitan dengan elemen Informatika mana pun',
                    ],
                    'jawaban' => 0,
                    'pembahasan' => 'Pengolahan, pengelompokan, dan visualisasi data termasuk Analisis Data (AD), sedangkan logika percabangan IF dan alur rumus otomatis berkaitan erat dengan Algoritma & Pemrograman (AP).',
                ],
                [
                    'id' => 'm6_q3',
                    'pertanyaan' => 'Hal yang PALING perlu dihindari saat mempresentasikan hasil proyek di hadapan guru atau calon pengguna/klien adalah...',
                    'pilihan' => [
                        'A. Mendemokan prototipe secara langsung dengan 1 contoh input nyata.',
                        'B. Membaca teks panjang di slide kata demi kata sambil membelakangi audiens.',
                        'C. Membagi giliran bicara antar anggota tim sesuai peran masing-masing.',
                        'D. Menyampaikan kendala nyata dan rencana perbaikan di masa depan.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Slide berfungsi sebagai alat bantu visual (poin kunci & grafik), bukan naskah pidato untuk dibaca penuh. Kontak mata dan demo langsung membuat presentasi jauh lebih meyakinkan.',
                ],
            ],
            'refleksi' => 'Keberanian menjelaskan karya berbasis data di depan orang lain adalah bekal emas untuk sidang kuliah, wawancara beasiswa, maupun interview kerja!',
        ],

        7 => [
            'id' => 7,
            'nomor' => '07',
            'tanggal' => '1 – 5 Maret 2027',
            'fase' => 'Ramadan (Minggu 3 / Ujian Praktik)',
            'fase_badge' => 'zl-badge-warning',
            'durasi' => '5 JP / Integrasi Ujian Praktik Individu',
            'judul' => 'Paket Siap Lulus: CV ATS-Friendly, Etika Email & Jejak Digital',
            'judul_singkat' => 'CV ATS, Email & Jejak Digital',
            'ringkasan' => 'Bekal personal paling berharga sebelum Libur Lebaran & ASAJ! Setiap siswa mengubah pengalaman proyek Bab 6 menjadi 1 halaman CV ATS-Friendly, mempraktikkan etika pengiriman email lamaran/beasiswa profesional, mengaudit jejak digital, dan menuntaskan Asesmen Akhir.',
            'keterkaitan_buku' => 'Sub-bab I (Pengayaan) & Penilaian Praktik Individu Pasca-Proyek sebelum Libur Idul Fitri (8–19 Mar)',
            'tujuan' => [
                'Membedakan CV ATS-Friendly (untuk lamaran kerja formal & beasiswa) dengan CV desain grafis.',
                'Menyusun 1 halaman CV ATS-Friendly di HP dengan memasukkan peran & hasil proyek Bab 6 sebagai Pengalaman Proyek nyata.',
                'Mengirim email lamaran kerja / permohonan beasiswa dengan etika profesional (subjek jelas, badan email sopan, penamaan file PDF rapi).',
                'Mengaudit kebersihan jejak digital dan keamanan akun pribadi (2FA & anti-phishing) serta menyelesaikan Asesmen Akhir (KKTP 75).',
            ],
            'sesi' => [
                'a' => [
                    'label' => 'Sesi A — 2 JP (Padat Ramadan) • Bedah CV ATS, Etika Email & Keamanan Jejak Digital',
                    'langkah' => [
                        'Guru membedah apa itu sistem ATS (Applicant Tracking System) yang dipakai HRD perusahaan dan kesalahan fatal CV lulusan baru (foto tidak rapi, layout 2 kolom berantakan, tidak menulis pengalaman proyek/skill).',
                        'Belajar teknik menulis poin pengalaman proyek pakai pola Aksi + Alat + Hasil (contoh: "Membangun sistem pencatatan kasir UMKM menggunakan Google Forms & Sheets (VLOOKUP/SUMIF) untuk memantau laba harian").',
                        'Bedah 7 aturan Etika Email Profesional + kesadaran Jejak Digital & keamanan akun (waspada lowongan palsu/phishing, aktifkan 2FA pada akun Gmail).',
                    ],
                ],
                'b' => [
                    'label' => 'Sesi B — 3 JP (Padat Ramadan / Ujian Praktik Individu) • Studio CV ATS & Kirim Email Praktik',
                    'langkah' => [
                        'Setiap siswa membuka menu "CV & Email" di Zarnizar Learning lewat HP untuk menyusun CV ATS 1 halaman dan menyimpannya sebagai PDF dengan format nama: CV_[Nama_Lengkap]_2027.pdf.',
                        'Praktik Individu / Ujian Praktik: kirim 1 email profesional (pilih jalur Lamaran Kerja atau Permohonan Beasiswa/Magang) ke alamat email guru dengan subjek benar, badan email rapi, link portofolio proyek, dan lampiran PDF CV.',
                        'Tuntaskan Asesmen Akhir (10 soal, KKTP 75) pada menu Asesmen Akhir & simpan PDF lembar hasilnya!',
                    ],
                ],
            ],
            'konsep' => [
                [
                    'judul' => '1. Rahasia CV ATS-Friendly untuk Lulusan SMA (Tanpa Pengalaman Kerja)',
                    'deskripsi' => 'Banyak lulusan SMA bingung: "Saya belum pernah kerja, mau tulis apa di CV?" Jawabannya: tuliskan Pengalaman Proyek Nyata (Proyek Bab 6), Organisasi/Ekskul, dan Keterampilan Digital terukur!',
                    'poin' => [
                        'Layout 1 kolom bersih (hitam-putih), tanpa grafik bar bintang-bintang (seperti "Excel 4/5 bintang" — HRD tidak bisa membacanya!).',
                        'Tulis skill spesifik: "Google Sheets (SUMIF, COUNTIF, VLOOKUP, Grafik)", "Google Docs & Forms", "Canva", "Literasi AI".',
                        'Masukkan Proyek Bab 6 sebagai "Pengalaman Proyek" lengkap dengan peran Anda (misal Data Analyst / Project Manager) dan link portofolio!',
                    ],
                ],
                [
                    'judul' => '2. Etika Kirim Email Profesional & Audit Jejak Digital',
                    'deskripsi' => 'Di dunia kerja maupun kampus, mengirim email kosong tanpa subjek dan hanya melampirkan file "Untitled document.pdf" sering membuat lamaran langsung ditolak.',
                    'poin' => [
                        'Gunakan alamat email nama asli yang rapi (contoh: ahmad.fauzan@gmail.com, hindari email alay/nama game).',
                        'Isi Subjek email dengan jelas: Lamaran Posisi Admin Operasional - Ahmad Fauzan.',
                        'Tulis salam pembuka, maksud singkat 2–3 paragraf, daftar lampiran, dan salam penutup beserta nomor WA aktif.',
                        'Waspada lowongan kerja palsu (phishing): perusahaan resmi tidak pernah meminta transfer uang biaya tes/travel atau meminta kode OTP!',
                    ],
                ],
            ],
            'tips_hp' => [
                'Pakai fitur Studio CV ATS langsung di website ini (menu "CV & Email"): cukup isi form di HP → cek preview 1 halaman → tap "Cetak / Simpan PDF" → langsung jadi PDF ATS bersih!',
                'Sebelum mengirim email di aplikasi Gmail HP, cek ulang nama file PDF: pastikan bukan "download (1).pdf", melainkan "CV_NamaLengkap_2027.pdf".',
                'Aktifkan Verifikasi 2 Langkah (2FA) di Akun Google HP Anda agar akun Gmail yang dipakai mendaftar kampus (SNPMB) dan melamar kerja aman dari peretasan.',
            ],
            'jalur' => [
                'umkm' => [
                    'judul' => 'Contoh Poin CV — Alumni Sub-Tema A (UMKM)',
                    'isi' => 'Pengalaman Proyek: "Digitalisasi Pencatatan Keuangan UMKM [Nama Usaha] — Peran: Data Analyst (Jan–Feb 2027). Merancang form order digital dan dashboard laba rugi otomatis menggunakan Google Forms & Google Sheets (VLOOKUP, SUMIF, IF) serta membuat katalog web mini di Canva."',
                ],
                'karier' => [
                    'judul' => 'Contoh Poin CV — Alumni Sub-Tema B (Riset Kuliah/Kerja)',
                    'isi' => 'Pengalaman Proyek: "Riset Pemetaan Kesiapan Pasca-SMA Siswa Kelas XII SMAN 4 Tasikmalaya — Peran: Peneliti & Analis Data (Jan–Feb 2027). Mengumpulkan 30+ data responden via Google Forms, mengolah statistik deskriptif dengan Google Sheets (COUNTIF, AVERAGE, Grafik), dan menyusun laporan riset serta infografis."',
                ],
            ],
            'copy_blocks' => [
                [
                    'label' => 'Contoh Badan Email Lamaran Kerja Profesional (Siap Salin ke Gmail HP)',
                    'bahasa' => 'email-lamaran.txt',
                    'isi' => "Subjek: Lamaran Pekerjaan Staf Administrasi - [Nama Lengkap]\n\nYth. Bapak/Ibu HRD [Nama Perusahaan],\n\nDengan hormat,\nSaya [Nama Lengkap], lulusan SMA Negeri 4 Tasikmalaya tahun 2027. Melalui email ini, saya bermaksud melamar posisi [Nama Posisi] di perusahaan yang Bapak/Ibu pimpin.\n\nSaya memiliki keterampilan operasional pengolahan data menggunakan Google Sheets/Excel (VLOOKUP, SUMIF, COUNTIF, IF), penyusunan dokumen profesional, kolaborasi cloud, serta pengalaman membangun proyek sistem pencatatan digital berbasis data.\n\nSebagai bahan pertimbangan, saya melampirkan CV (PDF) dan tautan portofolio proyek:\n- Portofolio Proyek: [Tempel Link Canva Website / Drive Viewer]\n\nBesar harapan saya dapat mengikuti tahap wawancara. Atas perhatian Bapak/Ibu, saya ucapkan terima kasih.\n\nHormat saya,\n[Nama Lengkap]\nNo. WhatsApp: [08xx-xxxx-xxxx]",
                ],
            ],
            'checklist' => [
                'CV ATS-Friendly 1 halaman selesai dibuat lewat Studio CV Builder dan disimpan sebagai PDF rapi.',
                'Proyek Bab 6 sudah dicantumkan di bagian Pengalaman Proyek beserta peran dan hasil konkretnya.',
                'Praktik mengirim email profesional (dengan subjek, badan email, dan lampiran CV PDF) ke guru telah selesai.',
                'Asesmen Akhir PLB (10 soal, KKTP 75) telah dikerjakan dan hasilnya disimpan.',
            ],
            'kuis' => [
                [
                    'id' => 'm7_q1',
                    'pertanyaan' => 'Cara penulisan pengalaman proyek Bab 6 di CV ATS-Friendly yang PALING kuat di mata HRD maupun panitia beasiswa adalah...',
                    'pilihan' => [
                        'A. "Pernah mengerjakan tugas kelompok Informatika di sekolah."',
                        'B. "Analis Data — Proyek Sistem Pencatatan UMKM: Mengolah data transaksi menggunakan Google Forms & Sheets (VLOOKUP, SUMIF) hingga menghasilkan dashboard laba otomatis."',
                        'C. "Menguasai Excel 5/5 bintang dan Canva 4/5 bintang."',
                        'D. Tidak menuliskan proyek sekolah sama sekali agar CV kosong.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Menuliskan peran, alat yang dikuasai (VLOOKUP/SUMIF/Forms), dan hasil konkret jauh lebih dipercaya HRD dibandingkan klaim bintang atau kalimat umum.',
                ],
                [
                    'id' => 'm7_q2',
                    'pertanyaan' => 'Seorang pelamar mengirim email lamaran kerja tanpa mengisi Subjek, badan email dibiarkan kosong, dan nama filenya adalah "IMG_20270301_scan.pdf". Apa yang PALING perlu diperbaiki?',
                    'pilihan' => [
                        'A. Cukup mengganti warna huruf email menjadi merah agar mencolok.',
                        'B. Mengisi subjek jelas (Posisi - Nama), menulis badan email pengantar yang sopan, dan menamai lampiran secara rapi (misal CV_NamaLengkap.pdf).',
                        'C. Mengirim email yang sama 10 kali berturut-turut supaya dibaca.',
                        'D. Mengubah lampiran CV menjadi file video.',
                    ],
                    'jawaban' => 1,
                    'pembahasan' => 'Subjek spesifik, badan email profesional, dan penamaan file standar menunjukkan ketelitian, etika komunikasi, dan kesiapan kerja seseorang.',
                ],
                [
                    'id' => 'm7_q3',
                    'pertanyaan' => 'Anda menerima pesan WhatsApp undangan wawancara kerja dari perusahaan besar yang meminta Anda mentransfer biaya akomodasi/tiket terlebih dahulu ke rekening pribadi dan mengirimkan kode OTP Gmail. Tindakan keamanan digital yang benar adalah...',
                    'pilihan' => [
                        'A. Segera mentransfer agar kursi pekerjaan tidak diambil orang lain.',
                        'B. Memberikan kode OTP hanya jika pengirim mengaku sebagai HRD.',
                        'C. Mengabaikan/memblokir karena itu ciri kuat penipuan (phishing/social engineering), lalu mengecek info resmi hanya melalui situs/kontak resmi perusahaan.',
                        'D. Mengirim foto KTP dan kartu keluarga untuk memastikan data benar.',
                    ],
                    'jawaban' => 2,
                    'pembahasan' => 'Rekrutmen resmi tidak pernah meminta transfer uang ke rekening pribadi atau kode OTP akun. Verifikasi selalu dilakukan melalui kanal resmi perusahaan.',
                ],
            ],
            'refleksi' => 'Selamat menuntaskan Informatika Kelas XII! Bawa bekal data, literasi AI, CV ATS, dan etika digital ini ke kampus maupun dunia kerja. Sukses selalu untuk masa depan Anda!',
        ],
    ],

    'asesmen' => [
        'judul' => 'Asesmen Akhir Bab 6: Praktik Lintas Bidang & Bekal Digital Pasca-SMA',
        'instruksi' => 'Jawablah seluruh 10 soal studi kasus di bawah ini dengan cermat. Setiap soal bernilai 10 poin (maksimal 100 poin) dengan batas ketuntasan KKTP 75 poin. Hasil dan pembahasan lengkap akan langsung ditampilkan dan dapat dicetak ke PDF.',
        'total_soal' => 10,
        'waktu_menit' => 30,
        'kktp_threshold' => 75,
        'soal' => [
            [
                'id' => 1,
                'tingkat' => 'Mudah',
                'topik' => 'Manajemen Tim & Tabel 6.3',
                'pertanyaan' => 'Dalam pelaksanaan Praktik Lintas Bidang (Tabel 6.3), pembagian 5 peran tim (Ketua Proyek, Pencari Data, Analisa Data, Pembuat Prototipe, Presentasi Data) bertujuan utama untuk...',
                'konteks' => null,
                'pilihan' => [
                    'A. Agar hanya Ketua Proyek yang mengerjakan seluruh laporan dan aplikasi.',
                    'B. Membangun kolaborasi terstruktur sesuai tanggung jawab tiap anggota sehingga seluruh tahapan proyek berjalan efektif dan adil.',
                    'C. Memastikan setiap anggota membuat proyek yang berbeda-beda dan tidak saling berhubungan.',
                    'D. Menghindari penggunaan penyimpanan cloud bersama.',
                ],
                'jawaban' => 1,
                'pembahasan' => 'Pembagian peran pada Tabel 6.3 melatih budaya kerja kolaboratif profesional di mana setiap anggota memiliki kontribusi spesifik namun tetap saling terintegrasi.',
            ],
            [
                'id' => 2,
                'tingkat' => 'Mudah',
                'topik' => 'Kolaborasi Cloud & Akses Drive',
                'pertanyaan' => 'Anda diminta melampirkan link Google Sheets Dashboard proyek pada CV untuk dilihat oleh HRD atau dosen pembimbing. Pengaturan berbagi (sharing) Google Drive yang PALING aman dan profesional adalah...',
                'konteks' => null,
                'pilihan' => [
                    'A. Dibatasi (Restricted) supaya tidak ada satu pun orang yang bisa membukanya.',
                    'B. Siapa saja yang memiliki link — Editor agar HRD bisa menghapus baris data.',
                    'C. Siapa saja yang memiliki link — Pelihat (Viewer) agar dapat langsung diakses tanpa meminta izin, namun rumus tetap terlindungi.',
                    'D. Mengirim tangkapan layar yang buram tanpa menyertakan link sama sekali.',
                ],
                'jawaban' => 2,
                'pembahasan' => 'Akses "Viewer (Pelihat)" menjamin penerima link dapat langsung melihat karya tanpa kendala izin akses, sekaligus menjaga integritas rumus dan data asli.',
            ],
            [
                'id' => 3,
                'tingkat' => 'Sedang',
                'topik' => 'Desain Input Data (Google Forms)',
                'pertanyaan' => 'Sebuah tim riset kelas XII membuat pertanyaan "Apa rencana Anda setelah lulus?" menggunakan tipe "Jawaban Singkat". Saat data masuk ke Sheets, muncul variasi jawaban: "kuliah", "Kuliah", "Mau kuliah", dan "Kuliah S1". Mengapa ini menjadi masalah saat analisis?',
                'konteks' => null,
                'pilihan' => [
                    'A. Google Sheets tidak dapat menyimpan huruf kapital.',
                    'B. Rumus COUNTIF("Kuliah") tidak akan menghitung variasi teks lain seperti "Mau kuliah" atau "Kuliah S1" sehingga hasil rekap menjadi tidak akurat.',
                    'C. Google Forms otomatis menghapus seluruh jawaban jika terlalu panjang.',
                    'D. Data tersebut tidak dapat diekspor menjadi PDF.',
                ],
                'jawaban' => 1,
                'pembahasan' => 'Data kategori yang tidak seragam merusak akurasi rumus agregasi (COUNTIF/SUMIF/VLOOKUP). Solusinya adalah memakai tipe Pilihan Ganda atau Dropdown sejak di Google Forms.',
            ],
            [
                'id' => 4,
                'tingkat' => 'Sedang',
                'topik' => 'Rumus Google Sheets (VLOOKUP)',
                'pertanyaan' => 'Perhatikan struktur tabel berikut. Rumus yang BENAR pada sel D2 (sheet Transaksi) untuk mengambil Harga Jual secara otomatis dari sheet Master (kolom ke-3) dan tetap aman saat disalin ke bawah adalah...',
                'konteks' => "Sheet 'Master' (A2:C10): Col A = Produk | Col B = Modal | Col C = Harga Jual\nSheet 'Transaksi':       Col B = Produk | Col C = Qty   | Col D = Harga Jual (Rumus)",
                'pilihan' => [
                    'A. =VLOOKUP(B2; Master!$A$2:$C$10; 3; FALSE)',
                    'B. =VLOOKUP(B2; Master!A2:C10; 2; TRUE)',
                    'C. =COUNTIF(Master!$A$2:$C$10; B2)',
                    'D. =SUM(Master!$A$2:$C$10)',
                ],
                'jawaban' => 0,
                'pembahasan' => 'Kunci pencarian adalah B2, rentang terkunci absolut Master!$A$2:$C$10, kolom Harga Jual berada di indeks kolom ke-3, dan FALSE memastikan pencocokan persis (exact match).',
            ],
            [
                'id' => 5,
                'tingkat' => 'Sedang',
                'topik' => 'Rumus Google Sheets (SUMIF vs COUNTIF)',
                'pertanyaan' => 'Pada rekap kasir UMKM, kolom B (B2:B50) berisi Nama Menu dan kolom F (F2:F50) berisi Total Omzet (Rp). Pemilik usaha ingin mengetahui TOTAL RUPIAH omzet khusus menu "Kopi Susu". Rumus yang tepat adalah...',
                'konteks' => 'Col B = Nama Menu | Col F = Total Omzet (Rp)',
                'pilihan' => [
                    'A. =COUNTIF(B2:B50; "Kopi Susu")',
                    'B. =SUMIF(B2:B50; "Kopi Susu"; F2:F50)',
                    'C. =AVERAGE(B2:B50; F2:F50)',
                    'D. =IF(B2="Kopi Susu"; F2)',
                ],
                'jawaban' => 1,
                'pembahasan' => 'SUMIF(rentang_kriteria; kriteria; rentang_jumlah) menjumlahkan angka di kolom F khusus untuk baris yang kolom B-nya bernilai "Kopi Susu". COUNTIF hanya menghitung jumlah transaksi, bukan total Rupiah.',
            ],
            [
                'id' => 6,
                'tingkat' => 'Menantang',
                'topik' => 'Debugging Rumus & Logika IF',
                'pertanyaan' => 'Dalam Dashboard Kesiapan Kuliah/Kerja, sel E2 berisi skor kesiapan siswa (skala 1–5). Anda ingin menampilkan status "Siap" jika skor >= 4, "Cukup" jika skor >= 3, dan "Perlu Bimbingan" jika di bawah 3. Rumus yang tepat adalah...',
                'konteks' => 'Skor di sel E2 (rentang 1 s.d. 5)',
                'pilihan' => [
                    'A. =IF(E2>=4; "Siap"; IF(E2>=3; "Cukup"; "Perlu Bimbingan"))',
                    'B. =IF(E2>=3; "Siap"; "Cukup")',
                    'C. =VLOOKUP(E2; "Siap"; "Cukup"; FALSE)',
                    'D. =COUNTIF(E2; ">=4")',
                ],
                'jawaban' => 0,
                'pembahasan' => 'Percabangan bertingkat (Nested IF) memeriksa syarat tertinggi dahulu (>=4 → "Siap"), lalu syarat kedua (>=3 → "Cukup"), dan sisanya masuk cabang else ("Perlu Bimbingan").',
            ],
            [
                'id' => 7,
                'tingkat' => 'Menantang',
                'topik' => 'Troubleshooting #VALUE! & #N/A',
                'pertanyaan' => 'Saat tim menguji prototipe kasir UMKM di HP, muncul pesan #N/A pada kolom VLOOKUP untuk baris produk "Teh Tarik", padahal di sheet Master produk itu ada. Penyebab PALING mungkin dan cara membungkus rumus agar baris kosong tetap bersih adalah...',
                'konteks' => 'Master!A5 = "Teh Tarik " (ada spasi di akhir) | Transaksi!B2 = "Teh Tarik"',
                'pilihan' => [
                    'A. Karena Google Sheets HP tidak mendukung huruf T; solusinya ganti nama produk.',
                    'B. Karena ada perbedaan karakter/spasi tersembunyi antara Master dan Transaksi; solusinya rapikan ejaan/pakai Dropdown yang sama dan bungkus rumus dengan IFERROR.',
                    'C. Karena harga terlalu murah; solusinya naikkan harga di Master.',
                    'D. Karena belum dibuatkan grafik lingkaran.',
                ],
                'jawaban' => 1,
                'pembahasan' => 'Pencocokan eksak (FALSE) pada VLOOKUP sensitif terhadap spasi berlebih di akhir teks. Menyamakan ejaan (atau menggunakan TRIM/Dropdown) serta membungkus rumus dengan IFERROR mengatasi #N/A secara tuntas.',
            ],
            [
                'id' => 8,
                'tingkat' => 'Sedang',
                'topik' => 'Literasi AI & Fact-Checking',
                'pertanyaan' => 'Saat menyusun laporan riset persiapan kuliah (Tabel 6.5), AI memberikan informasi bahwa "batas pendaftaran SNBP 2027 adalah tanggal 30 April 2027" tanpa mencantumkan tautan resmi. Langkah paling tepat sesuai literasi AI adalah...',
                'konteks' => null,
                'pilihan' => [
                    'A. Langsung mencetaknya di Poster Infografis mading sekolah karena AI selalu benar.',
                    'B. Melakukan fact-checking ke situs resmi panitia SNPMB/Kemendikdasmen sebelum memasukkan tanggal tersebut ke laporan dan infografis.',
                    'C. Menyalin jawaban AI lalu menghapus nama sumbernya agar terlihat seperti riset pribadi.',
                    'D. Meminta AI mengulang jawaban yang sama sebanyak 3 kali tanpa membuka sumber resmi.',
                ],
                'jawaban' => 1,
                'pembahasan' => 'AI dapat mengalami halusinasi pada tanggal/kebijakan terbaru. Verifikasi ke sumber primer/resmi (fact-checking) adalah keterampilan wajib di dunia akademik maupun profesional.',
            ],
            [
                'id' => 9,
                'tingkat' => 'Mudah',
                'topik' => 'CV ATS-Friendly',
                'pertanyaan' => 'Mengapa CV ATS-Friendly untuk melamar kerja atau beasiswa lebih menyarankan format 1 kolom bersih dengan deskripsi proyek konkret daripada desain penuh grafik batang/bintang keahlian?',
                'konteks' => null,
                'pilihan' => [
                    'A. Karena sistem ATS (Applicant Tracking System) memindai teks terstruktur dan kata kunci kompetensi, sementara grafik bintang tidak terukur dan sering gagal terbaca mesin.',
                    'B. Karena file PDF tidak dapat menampilkan warna selain hitam.',
                    'C. Karena lulusan SMA dilarang mencantumkan keterampilan komputer di CV.',
                    'D. Karena HRD tidak pernah membaca bagian pengalaman proyek.',
                ],
                'jawaban' => 0,
                'pembahasan' => 'Sistem pemindai CV (ATS) mengekstrak teks mentah dan kata kunci (seperti Google Sheets, VLOOKUP, Analisis Data). Layout 1 kolom bersih dan deskripsi proyek terukur memaksimalkan peluang lolos seleksi berkas.',
            ],
            [
                'id' => 10,
                'tingkat' => 'Menantang',
                'topik' => 'Etika Email & Keamanan Digital',
                'pertanyaan' => 'Manakah kombinasi kebiasaan digital yang PALING tepat diterapkan lulusan SMA saat memasuki dunia kerja dan perkuliahan?',
                'konteks' => null,
                'pilihan' => [
                    'A. Menggunakan email nama game, mengirim CV tanpa badan email, dan memakai password yang sama untuk semua akun.',
                    'B. Menggunakan email nama profesional, menulis subjek & badan email sopan, menamai lampiran PDF rapi, mengaktifkan 2FA, dan tidak pernah membagikan kode OTP.',
                    'C. Mengunggah foto KTP dan ijazah secara publik di media sosial agar mudah dicari HRD.',
                    'D. Mematikan seluruh fitur keamanan akun agar cepat login dari HP teman.',
                ],
                'jawaban' => 1,
                'pembahasan' => 'Kombinasi etika komunikasi profesional (email & penamaan file), kebersihan jejak digital, serta proteksi akun (2FA & anti-phishing OTP) adalah fondasi warga digital yang siap kerja dan siap kuliah.',
            ],
        ],
    ],
];
