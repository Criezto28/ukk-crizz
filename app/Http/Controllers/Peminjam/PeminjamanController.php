<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::where('user_id', session('user_id'))->with('alat')->get();
        return view('peminjam/index', compact('data'));
    }

    public function create()
    {
        $data = Alat::all();
        return view('peminjam.create', compact('data'));
    }

    public function store($id)
    {
        Peminjaman::create([
            'user_id' => session('user_id'),
            'alat_id' => $id,
            'tanggal_pinjam' => date('Y-m-d'),
            'status' => 'pending'
        ]);

        return redirect('/peminjam/index');
    }
}