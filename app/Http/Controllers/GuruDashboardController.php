<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\User;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $totalMateri = Materi::count();
        $totalSiswa  = User::where('role', 0)->count();
        $totalQuiz   = 0;

        return view('admin_guru.dashboard', compact(
            'totalMateri',
            'totalSiswa',
            'totalQuiz'
        ));
    }
}