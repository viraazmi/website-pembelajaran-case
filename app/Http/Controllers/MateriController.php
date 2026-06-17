<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
    {
        $materi = Materi::with('guru')->latest()->get();
        return view('admin_guru.materi', compact('materi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable',
            'total_xp' => 'required|integer|min:0',
            'kelas' => 'nullable|max:50',
        ]);

        Materi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'total_xp' => $request->total_xp,
            'kelas' => $request->kelas,
            'guru_id' => Auth::id(),
        ]);

        return back()->with('success', 'Materi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable',
            'total_xp' => 'required|integer|min:0',
            'kelas' => 'nullable|max:50',
        ]);

        $materi = Materi::findOrFail($id);
        $materi->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'total_xp' => $request->total_xp,
            'kelas' => $request->kelas,
        ]);

        return back()->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Materi::findOrFail($id)->delete();
        return back()->with('success', 'Materi berhasil dihapus!');
    }
}