<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        // Pencarian berdasarkan nama menu
        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Pengurutan: terbaru (default), termurah, termahal
        $urut = $request->input('urut', 'terbaru');

        match ($urut) {
            'termurah' => $query->orderBy('harga')->orderByDesc('id_menu'),
            'termahal' => $query->orderByDesc('harga')->orderByDesc('id_menu'),
            default    => $query->orderByDesc('id_menu'),
        };

        $menus = $query->paginate(6)->withQueryString();

        $kategoris = Menu::KATEGORI;

        return view('katalog.index', compact('menus', 'kategoris', 'urut'));
    }

    public function show(Menu $menu)
    {
        return view('katalog.show', compact('menu'));
    }

    // Halaman Tentang La Pastaia
    public function about()
    {
        $totalMenu = Menu::count();
        $kategoris = Menu::KATEGORI;

        return view('about', compact('totalMenu', 'kategoris'));
    }
}