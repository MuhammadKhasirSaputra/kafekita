<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with('menus')->get();
        $menus = Menu::where('tersedia', true)->with('kategori')->get();
        return view('home', compact('kategoris', 'menus'));
    }
}