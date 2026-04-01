<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KategoriController extends Controller
{
    public function index()
    {
        if (session('role') != 'admin') return redirect('/');

        $data = Kategori::all();
        return view('admin.kategori.index', compact('data'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect('/admin/kategori');
    }

    public function edit($id)
    {
        $data = Kategori::find($id);
        return view('admin.kategori.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        Kategori::find($id)->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect('/admin/kategori');
    }

    public function delete($id)
    {
        Kategori::find($id)->delete();
        return redirect('/admin/kategori');
    }
}
