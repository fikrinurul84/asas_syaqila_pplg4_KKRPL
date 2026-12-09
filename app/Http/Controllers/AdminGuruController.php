<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class AdminGuruController extends Controller
{
    // Menampilkan semua data guru
    public function index()
    {
        $gurus = Guru::latest()->get();

        return view('admin.guru.index', compact('gurus'));
    }

    // Menampilkan form tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // Menyimpan data guru baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ]);

        Guru::create($validated);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Menampilkan form edit guru
    public function edit(Guru $data_guru)
    {
        $guru = $data_guru;

        return view('admin.guru.edit', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, Guru $data_guru)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ]);

        $data_guru->update($validated);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy(Guru $data_guru)
    {
        $data_guru->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
