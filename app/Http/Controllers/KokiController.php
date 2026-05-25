<?php

namespace App\Http\Controllers;

use App\Models\Koki;
use Illuminate\Http\Request;

class KokiController extends Controller
{
    public function index()
    {
        $kokis = Koki::latest()->get();

        return view('kokis.index', compact('kokis'));
    }

    public function create()
    {
        return view('kokis.create');
    }

    public function store(Request $request)
    {
        Koki::create([
            'nama_koki' => $request->nama_koki,
            'no_hp' => $request->no_hp,
            'shift' => $request->shift
        ]);

        return redirect('/kokis')
            ->with('success', 'Data koki berhasil ditambah');
    }

    public function edit($id)
    {
        $koki = Koki::findOrFail($id);

        return view('kokis.edit', compact('koki'));
    }

    public function update(Request $request, $id)
    {
        $koki = Koki::findOrFail($id);

        $koki->update([
            'nama_koki' => $request->nama_koki,
            'no_hp' => $request->no_hp,
            'shift' => $request->shift
        ]);

        return redirect('/kokis')
            ->with('success', 'Data koki berhasil diupdate');
    }

    public function destroy($id)
    {
        $koki = Koki::findOrFail($id);

        $koki->delete();

        return redirect('/kokis')
            ->with('success', 'Data koki berhasil dihapus');
    }
}