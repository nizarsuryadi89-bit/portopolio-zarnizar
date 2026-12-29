<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PembelajaranController extends Controller
{
    /**
     * Tampilkan halaman Portal Menu Pembelajaran Zarnizar Learning (/pembelajaran)
     * agar siswa dapat memilih modul pembelajaran yang ingin dipelajari.
     */
    public function index(): View
    {
        $pythonMeta = config('pembelajaran.meta', []);
        $plbMeta = config('pembelajaran_plb.meta', []);

        $modules = [
            [
                'key' => 'plb',
                'semester' => 'Semester Genap • Aktif',
                'semester_badge' => 'zl-badge-success',
                'icon' => 'bi-kanban-fill',
                'icon_bg' => 'bg-success',
                'judul' => 'Bab 6 Praktik Lintas Bidang: UMKM & Kesiapan Pasca-SMA',
                'durasi' => '7 Minggu • 35 JP (2+3 JP)',
                'perangkat' => '100% Ramah HP',
                'ringkasan' => $plbMeta['deskripsi'] ?? '',
                'fitur' => [
                    'Timeline Kaldik Prov. Jawa Barat TA 2026/2027 (Pra-Ramadan & Ramadan)',
                    '2 Sub-Tema: Digitalisasi UMKM & Riset Kesiapan Kuliah/Kerja',
                    'Simulator Rumus Google Sheets (VLOOKUP, SUMIF, COUNTIF, IF) & Literasi AI',
                    'LKPD Digital (Tabel 6.1–6.13) + Studio CV ATS & Etika Email',
                ],
                'url' => route('pembelajaran.plb.index'),
                'cta' => 'Masuk Modul Bab 6 PLB',
                'cta_class' => 'zl-btn-primary',
                'total_unit' => count(config('pembelajaran_plb.minggu', [])),
                'unit_label' => 'Minggu',
                'shortcuts' => [
                    ['label' => 'LKPD Digital', 'url' => route('pembelajaran.plb.lkpd'), 'icon' => 'bi-file-earmark-spreadsheet'],
                    ['label' => 'Studio CV ATS', 'url' => route('pembelajaran.plb.cv'), 'icon' => 'bi-person-vcard'],
                    ['label' => 'Asesmen PLB', 'url' => route('pembelajaran.plb.asesmen'), 'icon' => 'bi-clipboard-check'],
                ],
            ],
            [
                'key' => 'python',
                'semester' => 'Semester Ganjil • Dasar',
                'semester_badge' => 'zl-badge-primary',
                'icon' => 'bi-terminal-fill',
                'icon_bg' => 'bg-primary',
                'judul' => 'Belajar Memahami Kode Python (Code Reading)',
                'durasi' => '4 Pertemuan • 8 JP',
                'perangkat' => 'Interactive Tracer & Playground',
                'ringkasan' => $pythonMeta['deskripsi'] ?? '',
                'fitur' => [
                    'Dasar Variabel, Tipe Data & Eksekusi Sekuensial Python',
                    'Operator, Logika Boolean & Percabangan if-elif-else',
                    'Struktur Data List, Perulangan for & Trace Table',
                    'Interactive Code Tracer, Playground Python & Asesmen (KKTP 75)',
                ],
                'url' => route('pembelajaran.python.index'),
                'cta' => 'Masuk Modul Python',
                'cta_class' => 'zl-btn-outline',
                'total_unit' => count(config('pembelajaran.pertemuan', [])),
                'unit_label' => 'Pertemuan',
                'shortcuts' => [
                    ['label' => 'Pertemuan 1', 'url' => route('pembelajaran.pertemuan', 1), 'icon' => 'bi-play-circle'],
                    ['label' => 'Asesmen Python', 'url' => route('pembelajaran.asesmen'), 'icon' => 'bi-clipboard-check'],
                    ['label' => 'Hasil Python', 'url' => route('pembelajaran.hasil'), 'icon' => 'bi-trophy'],
                ],
            ],
        ];

        return view('pembelajaran.hub', [
            'meta' => $plbMeta ?: $pythonMeta,
            'modules' => $modules,
        ]);
    }

    /**
     * Tampilkan beranda modul Belajar Membaca Kode Python (/pembelajaran/python).
     */
    public function python(): View
    {
        $meta = config('pembelajaran.meta', []);
        $pertemuanList = config('pembelajaran.pertemuan', []);
        $asesmenMeta = [
            'total_soal' => config('pembelajaran.asesmen.total_soal', 10),
            'waktu_menit' => config('pembelajaran.asesmen.waktu_menit', 30),
            'kktp_threshold' => config('pembelajaran.asesmen.kktp_threshold', 75),
        ];

        return view('pembelajaran.index', [
            'meta' => $meta,
            'pertemuanList' => $pertemuanList,
            'asesmenMeta' => $asesmenMeta,
        ]);
    }

    /**
     * Tampilkan halaman materi pertemuan Python tertentu (1 s.d. 4).
     */
    public function pertemuan(int $id): View
    {
        $pertemuan = config('pembelajaran.pertemuan.'.$id);
        abort_unless(is_array($pertemuan), 404, 'Materi pertemuan tidak ditemukan.');

        $meta = config('pembelajaran.meta', []);
        $prevId = $id > 1 ? $id - 1 : null;
        $nextId = $id < 4 ? $id + 1 : null;

        return view('pembelajaran.pertemuan', [
            'meta' => $meta,
            'pertemuan' => $pertemuan,
            'id' => $id,
            'prevId' => $prevId,
            'nextId' => $nextId,
        ]);
    }

    /**
     * Tampilkan lembar asesmen akhir Python (10 soal membaca kode).
     */
    public function asesmen(): View
    {
        $meta = config('pembelajaran.meta', []);
        $asesmen = config('pembelajaran.asesmen', []);

        return view('pembelajaran.asesmen', [
            'meta' => $meta,
            'asesmen' => $asesmen,
            'soal' => $asesmen['soal'] ?? [],
        ]);
    }

    /**
     * Tampilkan hasil asesmen Python siswa (dinamis via localStorage / fallback).
     */
    public function hasil(): View
    {
        $meta = config('pembelajaran.meta', []);
        $asesmen = config('pembelajaran.asesmen', []);

        return view('pembelajaran.hasil', [
            'meta' => $meta,
            'asesmen' => $asesmen,
            'soal' => $asesmen['soal'] ?? [],
        ]);
    }
}
