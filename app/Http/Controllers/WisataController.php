<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    public function index()
    {
        $wisata = Wisata::latest()->get();

        return view('admin.wisata.index', compact('wisata'));
    }

    public function create()
    {
        return view('admin.wisata.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'harga' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = $request->file('gambar')->store('wisata', 'public');

        Wisata::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('wisata.index')
            ->with('success', 'Data wisata berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $wisata = Wisata::findOrFail($id);

        return view('admin.wisata.show', compact('wisata'));
    }

    public function edit(string $id)
    {
        $wisata = Wisata::findOrFail($id);

        return view('admin.wisata.edit', compact('wisata'));
    }

    
    public function update(Request $request, string $id)
    {
        $wisata = Wisata::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'harga' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = $wisata->gambar;

        if ($request->hasFile('gambar')) {

            if ($gambar && !filter_var($gambar, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($gambar);
            }

            $gambar = $request->file('gambar')->store('wisata', 'public');
        }

        $wisata->update([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('wisata.index')
            ->with('success', 'Data wisata berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $wisata = Wisata::findOrFail($id);
        $wisata->delete();

        return redirect()->route('wisata.index')->with('success', 'Data wisata berhasil dihapus.');
    }
}
