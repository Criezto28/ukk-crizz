<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;
use App\Models\Kategori;

class AlatController extends Controller
{
    public function index()
    {
        if (session('role') != 'admin') return redirect('/');

        $alat = Alat::all();
        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.alat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        Alat::create([
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect('/admin/alat');
    }

    public function edit($id)
    {
        $alat = Alat::find($id);
        $kategori = Kategori::all();

        return view('admin.alat.edit', compact('alat', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        Alat::find($id)->update([
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect('/admin/alat');
    }

    public function delete($id)
    {
        Alat::find($id)->delete();
        return redirect('/admin/alat');
    }
}
