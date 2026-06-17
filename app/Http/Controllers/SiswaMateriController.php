<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;

class SiswaMateriController extends Controller
{
    public function index(Request $request)
    {
        $siswaId = auth()->id();
        $search  = $request->get('search');

        $materis = Materi::with([
            'guru',
            'progressSiswa' => fn($q) => $q->where('siswa_id', $siswaId)
        ])
        ->when($search, fn($q) =>
            $q->where('judul', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%")
              ->orWhereHas('guru', fn($q2) =>
                  $q2->where('name', 'like', "%{$search}%")
              )
        )
        ->latest()
        ->paginate(9)
        ->withQueryString();

        return view('siswa.materi', compact('materis'));
    }
}