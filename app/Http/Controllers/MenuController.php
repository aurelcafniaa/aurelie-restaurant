<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        return view('menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'harga' => 'required',
            'kategori' => 'required',
            'stok' => 'required',
            'gambar' => 'required|image'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = time() . '.' .
                $request->gambar->extension();

            $request->gambar->move(
                public_path('menu_images'),
                $gambar
            );
        }

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'gambar' => $gambar,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'stok' => $request->stok
        ]);

        return redirect('/menus')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $gambar = $menu->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = time() . '.' .
                $request->gambar->extension();

            $request->gambar->move(
                public_path('menu_images'),
                $gambar
            );
        }

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'gambar' => $gambar,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'stok' => $request->stok
        ]);

        return redirect('/menus')
            ->with('success', 'Menu berhasil diupdate');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return redirect('/menus')
            ->with('success', 'Menu berhasil dihapus');
    }
}