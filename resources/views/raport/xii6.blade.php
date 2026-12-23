<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Pembagian Raport Kelas XII 6 - SMAN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Playfair+Display:wght@600;700&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DM Sans', sans-serif;
            background-color: #ffffff;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            height: 100vh;
            gap: 0.75rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark body {
            background-color: #1f1f1f;
            color: #e5e7eb;
        }

        #nav-controls {
            flex-shrink: 0;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.6rem 1.5rem;
            user-select: none;
            -webkit-user-select: none;
        }

        .nav-group {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            height: 2.25rem;
            padding: 0 0.95rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .home-link:hover {
            background: #e2e8f0;
        }

        html.dark .home-link {
            background: #2d3748;
            color: #f8fafc;
        }

        html.dark .home-link:hover {
            background: #374151;
        }

        .slide-nav-pill {
            display: inline-flex;
            align-items: center;
            height: 2.25rem;
            background: #faf9f9;
            border-radius: 48px;
            padding: 0.25rem;
            gap: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 2px rgb(0 0 0 / 0.08);
        }

        html.dark .slide-nav-pill {
            background: #1f2937;
        }

        .nav-icon-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 2rem;
            width: 2rem;
            color: #000000;
            border: none;
            background: transparent;
            padding: 0;
            line-height: 0;
            cursor: pointer;
            transition: color 0.2s ease, opacity 0.2s ease;
            overflow: hidden;
        }

        html.dark .nav-icon-btn {
            color: #e5e7eb;
        }

        .nav-icon-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        #slide-counter {
            font-weight: 500;
            color: #000000;
            font-variant-numeric: tabular-nums;
            font-size: 15px;
            line-height: 20px;
            user-select: none;
        }

        html.dark #slide-counter {
            color: #e5e7eb;
        }

        .action-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            height: 2.25rem;
            padding: 0 0.75rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            border-radius: 9999px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            color: #374151;
            border: 1px solid rgba(15, 23, 42, 0.08);
            cursor: pointer;
            font-family: inherit;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .action-icon-btn:hover {
            color: #000000;
        }

        html.dark .action-icon-btn {
            background: rgba(31, 41, 55, 0.85);
            color: #d1d5db;
            border-color: rgba(255, 255, 255, 0.1);
        }

        html.dark .action-icon-btn:hover {
            color: #ffffff;
        }

        .action-icon-btn.icon-only {
            width: 2.25rem;
            padding: 0;
        }

        .icon-svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .hidden {
            display: none !important;
        }

        #slideshow-holder {
            flex-grow: 1;
            width: 100%;
            padding: 0.25rem 1rem 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 0;
            overflow: hidden;
        }

        #slideshow-wrapper {
            width: 1280px;
            height: 720px;
            position: relative;
            flex-shrink: 0;
            border-radius: 0.5rem;
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            overflow: hidden;
        }

        .slide-container {
            width: 100%;
            height: 100%;
            overflow: hidden;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.45s ease-in-out;
        }

        .slide-container.active {
            opacity: 1;
            pointer-events: auto;
        }

        .student-photo {
            width: 100%;
            height: 175px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 8px;
            background-color: #e2e8f0;
            display: block;
        }

        @media (max-width: 640px) {
            #nav-controls {
                padding: 0.5rem 0.75rem;
            }

            .btn-label {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div id="nav-controls">
        <div class="nav-group">
            <a href="{{ route('site.home') }}" class="home-link" title="Kembali ke Beranda Zarnizar.com">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span class="btn-label">Beranda</span>
            </a>
            <div class="slide-nav-pill" role="navigation" aria-label="Navigasi slide">
                <button id="prev-slide" type="button" class="nav-icon-btn" aria-label="Slide sebelumnya">
                    <svg class="icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <span id="slide-counter" data-format="compact">1 of 13</span>
                <button id="next-slide" type="button" class="nav-icon-btn" aria-label="Slide berikutnya">
                    <svg class="icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="nav-group">
            <button id="fullscreen-toggle" type="button" class="action-icon-btn" aria-label="Mode layar penuh" title="Layar penuh (F)">
                <i id="fullscreen-enter-icon" class="fa-solid fa-expand" aria-hidden="true"></i>
                <i id="fullscreen-exit-icon" class="fa-solid fa-compress hidden" aria-hidden="true"></i>
                <span id="fullscreen-label" class="btn-label">Fullscreen</span>
            </button>
            <button id="theme-toggle" type="button" class="action-icon-btn icon-only" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                <svg id="theme-toggle-dark-icon" class="icon-svg hidden" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
                <svg id="theme-toggle-light-icon" class="icon-svg hidden" fill="currentColor" viewBox="0 -960 960 960">
                    <path d="M480-280q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T680-480q0 83-58.5 141.5T480-280ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="slideshow-holder">
        <div id="slideshow-wrapper">
            <!-- Slide 1: Title Slide -->
            <div class="slide-container active" id="slide1" style="background:linear-gradient(rgba(15,23,42,0.82), rgba(15,23,42,0.88)), url('{{ $assets['dark_bg'] }}') center/cover no-repeat;padding:64px 80px;display:flex;flex-direction:row;align-items:center;justify-content:space-between;overflow:hidden;">
                <div style="display:flex;flex-direction:column;justify-content:center;max-width:640px;">
                    <p style="font-size:18px;font-weight:700;color:#eab308;margin:0 0 20px 0;letter-spacing:2px;text-transform:uppercase;">
                        SMA Negeri 4 Tasikmalaya
                    </p>
                    <h1 style="font-family:'Playfair Display',serif;font-size:64px;font-weight:700;color:#f8fafc;margin:0;line-height:1.15;">
                        Pembagian Raport<br>Kelas XII 6
                    </h1>
                    <p style="font-size:24px;color:#94a3b8;margin:24px 0 0 0;">
                        Six Econesth — Semester Ganjil 2026/2027
                    </p>
                    <div style="width:64px;height:4px;background:#eab308;margin:32px 0;"></div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <p style="font-size:18px;color:#e2e8f0;margin:0;">
                            Wali Kelas: <strong>NIZAR SURYADI, ST.</strong><br>
                            <span style="font-size:16px;color:#cbd5e1;">NIP: 198907152022211018</span>
                        </p>
                        <p style="font-size:18px;color:#e2e8f0;margin:8px 0 0 0;">
                            Guru BK: <strong>LISTIANINGSIH, S.Pd.</strong><br>
                            <span style="font-size:16px;color:#cbd5e1;">NIP: 19910120 202221 2 008</span>
                        </p>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;align-items:center;gap:24px;flex:0 0 420px;">
                    <div style="display:flex;align-items:center;gap:20px;">
                        <img src="{{ $assets['school_logo'] }}" alt="Logo SMAN 4 Tasikmalaya" style="width:84px;height:84px;object-fit:contain;">
                        <img src="{{ $assets['class_logo'] }}" alt="Logo Six Econesth" style="width:84px;height:84px;object-fit:contain;border-radius:50%;">
                    </div>
                    <img src="{{ $assets['teacher_photo'] }}" alt="Foto Wali Kelas Nizar Suryadi, ST." style="width:320px;height:390px;object-fit:contain;border-radius:12px;">
                </div>
            </div>

            <!-- Slide 2: Agenda Pertemuan -->
            <div class="slide-container" id="slide3" style="background:linear-gradient(rgba(248,250,252,0.92), rgba(248,250,252,0.92)), url('{{ $assets['light_bg'] }}') center/cover no-repeat;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 24px 0;">
                    Agenda Pertemuan
                </h2>
                <div style="flex-grow:1;display:flex;align-items:center;justify-content:center;width:100%;">
                    <div style="display:flex;gap:28px;width:100%;align-items:center;">
                        <div style="flex:1 1 0;background:#ffffff;border-radius:12px;padding:32px 24px;text-align:center;">
                            <p style="font-size:40px;font-weight:700;color:#0284c7;margin:0 0 12px 0;">01</p>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Pembukaan</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Sambutan wali kelas</p>
                        </div>
                        <div style="flex:1 1 0;background:#ffffff;border-radius:12px;padding:32px 24px;text-align:center;">
                            <p style="font-size:40px;font-weight:700;color:#0284c7;margin:0 0 12px 0;">02</p>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Evaluasi Akademik</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Laporan capaian kelas</p>
                        </div>
                        <div style="flex:1 1 0;background:#ffffff;border-radius:12px;padding:32px 24px;text-align:center;">
                            <p style="font-size:40px;font-weight:700;color:#0284c7;margin:0 0 12px 0;">03</p>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Info Kelulusan</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Persiapan semester genap</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Peringkat Terbaik Kelas XII 6 (1-5) -->
            <div class="slide-container" id="slide6b" style="background:#f8fafc;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 24px 0;">
                    Peringkat Terbaik Kelas XII 6 (1–5)
                </h2>
                <div style="flex-grow:1;display:flex;flex-direction:column;justify-content:center;width:100%;">
                    <table style="width:100%;border-collapse:collapse;background:#ffffff;border-radius:12px;overflow:hidden;">
                        <thead>
                            <tr style="background:#0f172a;color:#f8fafc;text-align:left;font-size:20px;">
                                <th style="padding:18px 24px;text-align:center;">R-K</th>
                                <th style="padding:18px 24px;">Nama Siswa</th>
                                <th style="padding:18px 24px;text-align:center;">JML</th>
                                <th style="padding:18px 24px;text-align:center;">Rata-Rata</th>
                                <th style="padding:18px 24px;text-align:center;">R-P</th>
                            </tr>
                        </thead>
                        <tbody style="font-size:20px;color:#1e293b;">
                            @foreach($topRankingsFirst as $row)
                                <tr style="{{ $loop->last ? '' : 'border-bottom:1px solid #e2e8f0;' }}{{ $row['highlight'] ? 'background:#fefce8;' : '' }}">
                                    <td style="padding:18px 24px;text-align:center;font-weight:700;color:{{ $row['rank_color'] }};">{{ $row['rank'] }}</td>
                                    <td style="padding:18px 24px;font-weight:{{ $row['name_weight'] }};">{{ $row['name'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;{{ $row['highlight'] ? 'font-weight:700;' : '' }}">{{ $row['total'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;{{ $row['highlight'] ? 'font-weight:700;' : '' }}">{{ $row['average'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;">{{ $row['parallel'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p style="font-size:16px;color:#64748b;margin:16px 0 0 0;text-align:right;">
                        Keterangan: R-K (Peringkat Kelas), R-P (Peringkat Paralel), Rata-Rata dari 14 mata pelajaran
                    </p>
                </div>
            </div>

            <!-- Slide 4: Peringkat Terbaik Kelas XII 6 (6-10) -->
            <div class="slide-container" id="slide6c" style="background:#ffffff;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 24px 0;">
                    Peringkat Terbaik Kelas XII 6 (6–10)
                </h2>
                <div style="flex-grow:1;display:flex;flex-direction:column;justify-content:center;width:100%;">
                    <table style="width:100%;border-collapse:collapse;background:#f8fafc;border-radius:12px;overflow:hidden;">
                        <thead>
                            <tr style="background:#0f172a;color:#f8fafc;text-align:left;font-size:20px;">
                                <th style="padding:18px 24px;text-align:center;">R-K</th>
                                <th style="padding:18px 24px;">Nama Siswa</th>
                                <th style="padding:18px 24px;text-align:center;">JML</th>
                                <th style="padding:18px 24px;text-align:center;">Rata-Rata</th>
                                <th style="padding:18px 24px;text-align:center;">R-P</th>
                            </tr>
                        </thead>
                        <tbody style="font-size:20px;color:#1e293b;">
                            @foreach($topRankingsSecond as $row)
                                <tr style="{{ $loop->last ? '' : 'border-bottom:1px solid #e2e8f0;' }}">
                                    <td style="padding:18px 24px;text-align:center;font-weight:700;color:{{ $row['rank_color'] }};">{{ $row['rank'] }}</td>
                                    <td style="padding:18px 24px;font-weight:{{ $row['name_weight'] }};">{{ $row['name'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;">{{ $row['total'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;">{{ $row['average'] }}</td>
                                    <td style="padding:18px 24px;text-align:center;">{{ $row['parallel'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p style="font-size:16px;color:#64748b;margin:16px 0 0 0;text-align:right;">
                        Keterangan: R-K (Peringkat Kelas), R-P (Peringkat Paralel), Rata-Rata dari 14 mata pelajaran
                    </p>
                </div>
            </div>

            <!-- Slide 5: Fokus Semester Genap -->
            <div class="slide-container" id="slide7" style="background:linear-gradient(rgba(248,250,252,0.92), rgba(248,250,252,0.92)), url('{{ $assets['light_bg'] }}') center/cover no-repeat;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 32px 0;">
                    Fokus Semester Genap
                </h2>
                <div style="flex-grow:1;display:flex;align-items:center;gap:48px;">
                    <div style="flex:1 1 0;display:flex;flex-direction:column;gap:20px;">
                        <h3 style="font-size:26px;font-weight:700;color:#0284c7;margin:0 0 8px 0;">Target Akademik</h3>
                        <ul style="font-size:20px;color:#334155;line-height:1.8;padding-left:24px;">
                            <li><strong>Ujian Sekolah:</strong> Persiapan intensif materi akhir.</li>
                            <li><strong>Nilai Raport:</strong> Konsistensi grafik peningkatan.</li>
                            <li><strong>Tugas Akhir:</strong> Penyelesaian proyek kelas XII.</li>
                        </ul>
                    </div>
                    <div style="width:2px;height:240px;background:#cbd5e1;"></div>
                    <div style="flex:1 1 0;display:flex;flex-direction:column;gap:20px;">
                        <h3 style="font-size:26px;font-weight:700;color:#eab308;margin:0 0 8px 0;">Studi Lanjut</h3>
                        <ul style="font-size:20px;color:#334155;line-height:1.8;padding-left:24px;">
                            <li><strong>SNBP:</strong> Pemetaan jurusan sesuai minat.</li>
                            <li><strong>SNBT:</strong> Latihan rutin soal literasi.</li>
                            <li><strong>Kedinasan:</strong> Persiapan fisik dan berkas.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Slide 6: Pesan Libur Semester -->
            <div class="slide-container" id="slide8" style="background:#ffffff;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 32px 0;">
                    Pesan Libur Semester
                </h2>
                <div style="flex-grow:1;display:flex;flex-direction:column;justify-content:center;gap:32px;max-width:960px;">
                    <div style="display:flex;gap:24px;width:100%;">
                        <div style="flex:1 1 0;background:#f8fafc;border-radius:12px;padding:24px 28px;border-left:5px solid #0284c7;">
                            <p style="font-size:16px;font-weight:700;color:#0284c7;margin:0 0 6px 0;text-transform:uppercase;letter-spacing:1px;">
                                <i class="fa-solid fa-calendar-days" style="margin-right:8px;" aria-hidden="true"></i>Jadwal Libur Semester
                            </p>
                            <p style="font-size:24px;font-weight:700;color:#0f172a;margin:0;">
                                24 Desember 2026 – 10 Januari 2027
                            </p>
                        </div>
                        <div style="flex:1 1 0;background:#fefce8;border-radius:12px;padding:24px 28px;border-left:5px solid #eab308;">
                            <p style="font-size:16px;font-weight:700;color:#ca8a04;margin:0 0 6px 0;text-transform:uppercase;letter-spacing:1px;">
                                <i class="fa-solid fa-school" style="margin-right:8px;" aria-hidden="true"></i>Mulai Masuk Kembali
                            </p>
                            <p style="font-size:24px;font-weight:700;color:#0f172a;margin:0;">
                                11 Januari 2027
                            </p>
                        </div>
                    </div>
                    <ul style="font-size:24px;color:#1e293b;line-height:1.85;padding-left:32px;margin:0;">
                        <li><strong>Kesehatan:</strong> Jaga kondisi fisik selama liburan.</li>
                        <li><strong>Belajar Mandiri:</strong> Mulai cicil persiapan SNBT.</li>
                        <li><strong>Komunikasi:</strong> Pantau grup informasi kelas secara aktif.</li>
                        <li><strong>Keluarga:</strong> Manfaatkan waktu berkualitas di rumah.</li>
                    </ul>
                </div>
            </div>

            <!-- Slide 7: Mekanisme Pembagian Raport -->
            <div class="slide-container" id="slide8b" style="background:#f8fafc;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 24px 0;">
                    Mekanisme Pembagian Raport
                </h2>
                <div style="flex-grow:1;display:flex;align-items:center;justify-content:center;width:100%;">
                    <div style="display:flex;gap:24px;align-items:center;width:100%;">
                        <div style="background:#ffffff;border-radius:12px;padding:32px 24px;flex:1 1 0;text-align:center;">
                            <i class="fa-solid fa-file-lines" style="font-size:36px;color:#0284c7;margin:0 0 16px 0;" aria-hidden="true"></i>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Kartu Ringkasan Nilai</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Satu lembar tren naik turun nilai.</p>
                        </div>
                        <div style="background:#ffffff;border-radius:12px;padding:32px 24px;flex:1 1 0;text-align:center;">
                            <i class="fa-solid fa-bullseye" style="font-size:36px;color:#eab308;margin:0 0 16px 0;" aria-hidden="true"></i>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Komitmen Target SNBP</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Paraf pilihan prodi bersama orang tua.</p>
                        </div>
                        <div style="background:#ffffff;border-radius:12px;padding:32px 24px;flex:1 1 0;text-align:center;">
                            <i class="fa-solid fa-stopwatch" style="font-size:36px;color:#0f172a;margin:0 0 16px 0;" aria-hidden="true"></i>
                            <h3 style="font-size:22px;font-weight:700;color:#0f172a;margin:0 0 8px 0;">Sesi Cepat 5 Menit</h3>
                            <p style="font-size:18px;color:#475569;margin:0;">Fokus evaluasi poin inti dan solusi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 8: Alur Pengambilan Raport -->
            <div class="slide-container" id="slide9" style="background:#f8fafc;padding:56px 72px;display:flex;flex-direction:column;overflow:hidden;">
                <h2 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:700;color:#0f172a;margin:0 0 24px 0;">
                    Alur Pengambilan Raport
                </h2>
                <div style="flex-grow:1;display:flex;align-items:center;gap:48px;">
                    <div style="flex:1 1 0;background:#ffffff;border-radius:16px;padding:40px;display:flex;flex-direction:column;gap:24px;">
                        <div style="display:flex;align-items:center;gap:20px;">
                            <i class="fa-solid fa-pen-to-square" style="font-size:28px;color:#0284c7;" aria-hidden="true"></i>
                            <p style="font-size:22px;color:#0f172a;margin:0;">1. Tanda tangan daftar hadir orang tua.</p>
                        </div>
                        <div style="display:flex;align-items:center;gap:20px;">
                            <i class="fa-solid fa-comments" style="font-size:28px;color:#eab308;" aria-hidden="true"></i>
                            <p style="font-size:22px;color:#0f172a;margin:0;">2. Diskusi singkat bersama wali kelas.</p>
                        </div>
                        <div style="display:flex;align-items:center;gap:20px;">
                            <i class="fa-solid fa-book-open" style="font-size:28px;color:#0f172a;" aria-hidden="true"></i>
                            <p style="font-size:22px;color:#0f172a;margin:0;">3. Penerimaan berkas raport semester ganjil.</p>
                        </div>
                    </div>
                    <div style="flex:0 0 320px;display:flex;justify-content:center;align-items:center;">
                        <img src="{{ $assets['class_logo'] }}" alt="Logo Six Econesth" style="width:240px;height:240px;object-fit:contain;border-radius:50%;">
                    </div>
                </div>
            </div>

            <!-- Slides 9-12: Galeri Profil Siswa XII 6 (1-37) -->
            @foreach($studentGallerySlides as $gallerySlide)
                <div class="slide-container" id="{{ $gallerySlide['id'] }}" style="background:{{ $gallerySlide['background'] }};padding:44px 56px;display:flex;flex-direction:column;overflow:hidden;">
                    <h2 style="font-family:'Playfair Display',serif;font-size:34px;font-weight:700;color:#0f172a;margin:0 0 20px 0;">
                        {{ $gallerySlide['title'] }}
                    </h2>
                    <div style="flex-grow:1;display:flex;flex-direction:column;justify-content:center;gap:20px;">
                        @foreach($gallerySlide['rows'] as $row)
                            <div style="display:flex;gap:16px;justify-content:center;width:100%;">
                                @foreach($row as $student)
                                    <div style="flex:{{ $gallerySlide['card_flex'] }};background:{{ $gallerySlide['card_background'] }};border-radius:10px;padding:12px;text-align:center;">
                                        <img src="{{ $student['photo'] }}" alt="{{ $student['alt'] }}" class="student-photo" loading="lazy">
                                        <p style="font-size:14px;font-weight:700;color:#0f172a;margin:0;line-height:1.25;">{{ $student['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Slide 13: Closing Slide -->
            <div class="slide-container" id="slide10" style="background:linear-gradient(rgba(15,23,42,0.82), rgba(15,23,42,0.88)), url('{{ $assets['dark_bg'] }}') center/cover no-repeat;padding:64px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;overflow:hidden;">
                <img src="{{ $assets['school_logo'] }}" alt="Logo SMAN 4 Tasikmalaya" style="width:120px;height:120px;object-fit:contain;margin:0 0 28px 0;border-radius:12px;">
                <h2 style="font-family:'Playfair Display',serif;font-size:56px;font-weight:700;color:#f8fafc;margin:0 0 16px 0;">
                    Terima Kasih
                </h2>
                <p style="font-size:24px;color:#94a3b8;margin:0 0 32px 0;">
                    Sukses selalu untuk Kelas XII 6 — Six Econesth
                </p>
                <div style="width:64px;height:4px;background:#eab308;margin:0 0 28px 0;"></div>
                <div style="display:flex;flex-direction:row;gap:48px;justify-content:center;align-items:flex-start;">
                    <p style="font-size:18px;color:#e2e8f0;margin:0;">
                        Wali Kelas<br>
                        <strong>NIZAR SURYADI, ST.</strong><br>
                        <span style="font-size:15px;color:#cbd5e1;">NIP: 198907152022211018</span>
                    </p>
                    <p style="font-size:18px;color:#e2e8f0;margin:0;">
                        Guru BK<br>
                        <strong>LISTIANINGSIH, S.Pd.</strong><br>
                        <span style="font-size:15px;color:#cbd5e1;">NIP: 19910120 202221 2 008</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function fetchFifeImageBlobUsingAlr(urlString) {
            if (urlString.startsWith('blob:') || urlString.startsWith('data:')) {
                throw new Error('Input URL is already a blob or data URL.');
            }
            let url = new URL(urlString, window.location.href);
            url.searchParams.set('alr', 'yes');
            for (let i = 0; i < 5; i++) {
                const response = await fetch(url.toString(), { credentials: 'include' });
                if (!response.ok) {
                    throw new Error(`Fetch received not OK response: ${response.status}`);
                }
                if (!response.headers.get('content-type')?.startsWith('text/plain')) {
                    const blob = await response.blob();
                    if (blob.size > 0 && blob.type.startsWith('image/')) {
                        return blob;
                    }
                    throw new Error('Fetched blob is not a valid image.');
                }
                url = new URL(await response.text());
            }
            throw new Error('Exceeded maximum number of redirects.');
        }

        async function updateImageSourcesUsingAlr() {
            await Promise.all(
                Array.from(document.querySelectorAll('img'), async (img) => {
                    if (img.src && img.src.includes('googleusercontent')) {
                        try {
                            const blob = await fetchFifeImageBlobUsingAlr(img.src);
                            img.src = URL.createObjectURL(blob);
                        } catch (error) {
                            // Keep original src fallback
                        }
                    }
                })
            );
        }

        async function updateBackgroundImagesUsingAlr() {
            const elementsToProcess = document.querySelectorAll('[style*="googleusercontent"]');
            const urlRegex = /url\((['"]?)(https?:\/\/.*?googleusercontent.*?)\1\)/;

            await Promise.all(
                Array.from(elementsToProcess, async (element) => {
                    const backgroundImage = element.style.backgroundImage;
                    const match = backgroundImage.match(urlRegex);

                    if (match && match[2]) {
                        const originalUrl = match[2];
                        try {
                            const blob = await fetchFifeImageBlobUsingAlr(originalUrl);
                            const blobUrl = URL.createObjectURL(blob);
                            element.style.backgroundImage = backgroundImage.replace(originalUrl, blobUrl);
                        } catch (error) {
                            // Keep original background fallback
                        }
                    }
                })
            );
        }

        function initializeSlideshowUi() {
            const slides = document.querySelectorAll('.slide-container');
            const prevButton = document.getElementById('prev-slide');
            const nextButton = document.getElementById('next-slide');
            const slideCounter = document.getElementById('slide-counter');
            const fullscreenBtn = document.getElementById('fullscreen-toggle');
            const fullscreenEnterIcon = document.getElementById('fullscreen-enter-icon');
            const fullscreenExitIcon = document.getElementById('fullscreen-exit-icon');
            const fullscreenLabel = document.getElementById('fullscreen-label');
            let currentSlide = 0;

            function updateUi() {
                slides.forEach((slide, index) => {
                    slide.classList.toggle('active', index === currentSlide);
                });
                prevButton.disabled = currentSlide === 0;
                nextButton.disabled = currentSlide === slides.length - 1;
                slideCounter.textContent = `${currentSlide + 1} / ${slides.length}`;
            }

            function showNextSlide() {
                if (currentSlide < slides.length - 1) {
                    currentSlide++;
                    updateUi();
                }
            }

            function showPrevSlide() {
                if (currentSlide > 0) {
                    currentSlide--;
                    updateUi();
                }
            }

            function updateFullscreenState() {
                const isFullscreen = Boolean(document.fullscreenElement);
                fullscreenEnterIcon.classList.toggle('hidden', isFullscreen);
                fullscreenExitIcon.classList.toggle('hidden', !isFullscreen);
                fullscreenLabel.textContent = isFullscreen ? 'Keluar' : 'Fullscreen';
                updateScale();
            }

            async function toggleFullscreen() {
                try {
                    if (!document.fullscreenElement) {
                        await document.documentElement.requestFullscreen();
                    } else {
                        await document.exitFullscreen();
                    }
                } catch (error) {
                    // Ignore fullscreen rejection
                }
            }

            nextButton.addEventListener('click', showNextSlide);
            prevButton.addEventListener('click', showPrevSlide);
            fullscreenBtn.addEventListener('click', toggleFullscreen);
            document.addEventListener('fullscreenchange', updateFullscreenState);

            document.addEventListener('keydown', (e) => {
                const el = e.target;
                if (el.isContentEditable || el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                    return;
                }
                if (e.key === 'ArrowRight' || e.key === 'PageDown' || e.key === ' ') {
                    e.preventDefault();
                    showNextSlide();
                } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
                    e.preventDefault();
                    showPrevSlide();
                } else if (e.key === 'Home') {
                    currentSlide = 0;
                    updateUi();
                } else if (e.key === 'End') {
                    currentSlide = slides.length - 1;
                    updateUi();
                } else if (e.key === 'f' || e.key === 'F') {
                    toggleFullscreen();
                }
            });

            const themeToggleBtn = document.getElementById('theme-toggle');
            const darkIcon = document.getElementById('theme-toggle-dark-icon');
            const lightIcon = document.getElementById('theme-toggle-light-icon');
            const htmlEl = document.documentElement;

            function setTheme(isDark) {
                htmlEl.classList.toggle('dark', isDark);
                darkIcon.classList.toggle('hidden', isDark);
                lightIcon.classList.toggle('hidden', !isDark);
                localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
            }

            const isDarkMode = localStorage.getItem('color-theme') === 'dark' ||
                (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
            setTheme(isDarkMode);
            themeToggleBtn.addEventListener('click', () => setTheme(!htmlEl.classList.contains('dark')));

            function updateScale() {
                const baseWidth = 1280;
                const baseHeight = 720;
                const slideshowWrapper = document.getElementById('slideshow-wrapper');
                const slideshowHolder = document.getElementById('slideshow-holder');

                const holderStyle = getComputedStyle(slideshowHolder);
                const paddingX = parseFloat(holderStyle.paddingLeft) + parseFloat(holderStyle.paddingRight);
                const paddingY = parseFloat(holderStyle.paddingTop) + parseFloat(holderStyle.paddingBottom);
                const availableWidth = Math.max(1, slideshowHolder.clientWidth - paddingX);
                const availableHeight = Math.max(1, slideshowHolder.clientHeight - paddingY);

                const scaleX = availableWidth / baseWidth;
                const scaleY = availableHeight / baseHeight;
                const finalScale = Math.min(scaleX, scaleY);

                slideshowWrapper.style.zoom = finalScale;
            }

            updateUi();
            updateFullscreenState();
            window.addEventListener('resize', updateScale);
        }

        document.addEventListener('DOMContentLoaded', () => {
            initializeSlideshowUi();
            Promise.all([updateImageSourcesUsingAlr(), updateBackgroundImagesUsingAlr()]);
        });
    </script>
</body>
</html>
