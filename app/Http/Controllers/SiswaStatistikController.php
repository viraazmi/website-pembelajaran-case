<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\SiswaMateriProgress;

class SiswaStatistikController extends Controller
{
    public function index()
    {
        $siswaId = auth()->id();

        // ── AMBIL SEMUA MATERI + PROGRESS SISWA INI ──────────────
        $semuaMateri = Materi::with([
            'guru',
            'progressSiswa' => fn($q) => $q->where('siswa_id', $siswaId)
        ])->latest()->get();

        // ── HITUNG STATISTIK ──────────────────────────────────────
        $totalXp       = 0;
        $modulSelesai  = 0;
        $modulBerjalan = 0;

        $semuaMateri->each(function ($m) use (&$totalXp, &$modulSelesai, &$modulBerjalan) {
            $p   = $m->progressSiswa->first();
            $pct = $p ? (int) $p->progress : 0;

            if ($pct > 0) {
                $totalXp += round(($pct / 100) * $m->total_xp);
            }

            if ($p && $p->status === 'selesai') {
                $modulSelesai++;
            } elseif ($pct > 0) {
                $modulBerjalan++;
            }
        });

        // ── SISTEM LEVEL ──────────────────────────────────────────
        $xpPerLevel = 400;
        $level      = floor($totalXp / $xpPerLevel) + 1;
        $xpDiLevel  = $totalXp % $xpPerLevel;
        $barWidth   = min(100, round(($xpDiLevel / $xpPerLevel) * 100));

        $levelLabel = match(true) {
            $level === 1 => 'Pemula',
            $level === 2 => 'Beginner Programmer',
            $level === 3 => 'Junior Programmer',
            $level === 4 => 'Mid Programmer',
            $level >= 5  => 'Senior Programmer',
            default      => 'Pemula',
        };

        // ── AKTIVITAS TERAKHIR ────────────────────────────────────
        $aktivitasTerakhir = SiswaMateriProgress::with('materi')
            ->where('siswa_id', $siswaId)
            ->where('progress', '>', 0)
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('siswa.statistik', compact(
            'semuaMateri',
            'totalXp',
            'modulSelesai',
            'modulBerjalan',
            'level',
            'levelLabel',
            'xpDiLevel',
            'xpPerLevel',
            'barWidth',
            'aktivitasTerakhir'
        ));
    }
}