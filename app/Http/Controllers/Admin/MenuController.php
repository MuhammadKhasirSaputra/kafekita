<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategori')->latest()->paginate(10);
        $kategoris = Kategori::all();
        return view('admin.menu.index', compact('menus', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tersedia'    => 'nullable|boolean',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('menus', 'public');
        }

        Menu::create([
            'nama'        => $request->nama,
            'slug'        => Str::slug($request->nama),
            'kategori_id' => $request->kategori_id,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'gambar'      => $gambar,
            'tersedia'    => $request->tersedia ?? true,
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama'        => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = $menu->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambar) Storage::disk('public')->delete($gambar);
            $gambar = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update([
            'nama'        => $request->nama,
            'slug'        => Str::slug($request->nama),
            'kategori_id' => $request->kategori_id,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'gambar'      => $gambar,
            'tersedia'    => $request->tersedia ?? false,
        ]);

        return redirect()->back()->with('success', 'Menu berhasil diupdate!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar) Storage::disk('public')->delete($menu->gambar);
        $menu->delete();
        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    public function create() { return redirect()->route('admin.menu.index'); }
    public function show(Menu $menu) { return redirect()->route('admin.menu.index'); }
    public function edit(Menu $menu) { return redirect()->route('admin.menu.index'); }
}