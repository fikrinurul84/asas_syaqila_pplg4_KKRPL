<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AdminAboutController extends Controller
{
    // Menampilkan halaman kelola About
    public function edit()
    {
        $about = About::first();

        if (!$about) {
            $about = About::create([]);
        }

        return view('admin.about.edit', compact('about'));
    }

    // Menyimpan perubahan About
    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:255',
            'kelas' => 'nullable|string|max:255',
            'jurusan' => 'nullable|string|max:255',
            'sekolah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'tentang_saya' => 'nullable|string',
            'tentang_website' => 'nullable|string',
        ]);

        $about = About::first();

        if (!$about) {
            $about = About::create($validated);
        } else {
            $about->update($validated);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'Informasi About berhasil diperbarui!');
    }
}
