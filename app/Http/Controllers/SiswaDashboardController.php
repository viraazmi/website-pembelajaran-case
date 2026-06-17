<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\SiswaMateriProgress;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $user    = auth()->user();
        $siswaId = $user->id;

        $semuaMateri = Materi::with([
            'guru',
            'progressSiswa' => fn($q) => $q->where('siswa_id', $siswaId)
        ])->get();

        $totalXp        = 0;
        $modulSelesai   = 0;
        $quizDikerjakan = 0; // nanti dari tabel quiz progress
        $modulTersedia  = $semuaMateri->count();

        $modulAktif = $semuaMateri->map(function ($materi) use (&$totalXp, &$modulSelesai) {
            $progress = $materi->progressSiswa->first();
            $pct      = $progress ? (int) $progress->progress : 0;
            $status   = $progress ? $progress->status : 'belum';

            if ($pct > 0) {
                $totalXp += round(($pct / 100) * $materi->total_xp);
            }

            if ($status === 'selesai') {
                $modulSelesai++;
            }

            $materi->progress_pct    = $pct;
            $materi->progress_status = $status === 'selesai' ? 'selesai'
                                     : ($pct > 0 ? 'aktif' : 'belum');
            return $materi;

        })->filter(fn($m) => $m->progress_status !== 'selesai')->take(4);

        // ── SISTEM LEVEL ──────────────────────────────────────────
        // Level 1 : 0   – 399 XP
        // Level 2 : 400 – 799 XP
        // Level 3 : 800 – 1199 XP  dst. (setiap 400 XP naik 1 level)
        $xpPerLevel   = 400;
        $level        = floor($totalXp / $xpPerLevel) + 1;
        $xpDiLevel    = $totalXp % $xpPerLevel;   // XP di level sekarang
        $xpUntukNaik  = $xpPerLevel;              // selalu 400 untuk naik

        $levelLabel = match(true) {
            $level === 1 => 'Pemula',
            $level === 2 => 'Beginner Programmer',
            $level === 3 => 'Junior Programmer',
            $level === 4 => 'Mid Programmer',
            $level >= 5  => 'Senior Programmer',
            default      => 'Pemula',
        };
        // ──────────────────────────────────────────────────────────

        return view('siswa.dashboard', compact(
            'totalXp',
            'modulSelesai',
            'modulTersedia',
            'quizDikerjakan',
            'modulAktif',
            'level',
            'levelLabel',
            'xpDiLevel',
            'xpUntukNaik'
        ));
    }
}