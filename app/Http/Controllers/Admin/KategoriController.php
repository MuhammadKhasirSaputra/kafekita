<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('menus')->latest()->paginate(10);
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100|unique:kategoris,nama',
            'deskripsi'=> 'nullable|string',
        ]);

        Kategori::create([
            'nama'     => $request->nama,
            'slug'     => Str::slug($request->nama),
            'deskripsi'=> $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama'     => 'required|string|max:100|unique:kategoris,nama,' . $kategori->id,
            'deskripsi'=> 'nullable|string',
        ]);

        $kategori->update([
            'nama'     => $request->nama,
            'slug'     => Str::slug($request->nama),
            'deskripsi'=> $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    public function create() { return redirect()->route('admin.kategori.index'); }
    public function show(Kategori $kategori) { return redirect()->route('admin.kategori.index'); }
    public function edit(Kategori $kategori) { return redirect()->route('admin.kategori.index'); }
}