<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PembelajaranPlbController extends Controller
{
    /**
     * Tampilkan beranda microsite Zarnizar Learning — Bab 6 PLB Semester Genap.
     */
    public function index(): View
    {
        $meta = config('pembelajaran_plb.meta', []);
        $kaldik = config('pembelajaran_plb.kaldik', []);
        $subtema = config('pembelajaran_plb.subtema', []);
        $peranTim = config('pembelajaran_plb.peran_tim', []);
        $mingguList = config('pembelajaran_plb.minggu', []);
        $asesmenMeta = [
            'total_soal' => config('pembelajaran_plb.asesmen.total_soal', 10),
            'waktu_menit' => config('pembelajaran_plb.asesmen.waktu_menit', 30),
            'kktp_threshold' => config('pembelajaran_plb.asesmen.kktp_threshold', 75),
        ];

        return view('pembelajaran.plb.index', [
            'meta' => $meta,
            'kaldik' => $kaldik,
            'subtema' => $subtema,
            'peranTim' => $peranTim,
            'mingguList' => $mingguList,
            'asesmenMeta' => $asesmenMeta,
        ]);
    }

    /**
     * Tampilkan halaman materi minggu tertentu (1 s.d. 7).
     */
    public function minggu(int $id): View
    {
        $minggu = config('pembelajaran_plb.minggu.'.$id);
        abort_unless(is_array($minggu), 404, 'Materi minggu tidak ditemukan.');

        $meta = config('pembelajaran_plb.meta', []);
        $totalMinggu = count(config('pembelajaran_plb.minggu', []));
        $prevId = $id > 1 ? $id - 1 : null;
        $nextId = $id < $totalMinggu ? $id + 1 : null;

        return view('pembelajaran.plb.minggu', [
            'meta' => $meta,
            'minggu' => $minggu,
            'id' => $id,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'totalMinggu' => $totalMinggu,
        ]);
    }

    /**
     * Tampilkan LKPD Digital Interaktif Bab 6 (Tabel 6.1 s.d. 6.13) siap cetak PDF.
     */
    public function lkpd(): View
    {
        return view('pembelajaran.plb.lkpd', [
            'meta' => config('pembelajaran_plb.meta', []),
            'peranTim' => config('pembelajaran_plb.peran_tim', []),
            'subtema' => config('pembelajaran_plb.subtema', []),
        ]);
    }

    /**
     * Tampilkan Studio Paket Siap Lulus: Generator CV ATS-Friendly & Etika Email.
     */
    public function cvBuilder(): View
    {
        return view('pembelajaran.plb.cv-builder', [
            'meta' => config('pembelajaran_plb.meta', []),
        ]);
    }

    /**
     * Tampilkan lembar asesmen akhir Bab 6 PLB (10 soal studi kasus).
     */
    public function asesmen(): View
    {
        $meta = config('pembelajaran_plb.meta', []);
        $asesmen = config('pembelajaran_plb.asesmen', []);

        return view('pembelajaran.plb.asesmen', [
            'meta' => $meta,
            'asesmen' => $asesmen,
            'soal' => $asesmen['soal'] ?? [],
        ]);
    }

    /**
     * Tampilkan lembar hasil asesmen akhir Bab 6 PLB (localStorage + cetak PDF).
     */
    public function hasil(): View
    {
        $meta = config('pembelajaran_plb.meta', []);
        $asesmen = config('pembelajaran_plb.asesmen', []);

        return view('pembelajaran.plb.hasil', [
            'meta' => $meta,
            'asesmen' => $asesmen,
            'soal' => $asesmen['soal'] ?? [],
        ]);
    }
}
