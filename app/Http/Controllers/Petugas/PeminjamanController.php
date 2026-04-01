<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with('user', 'alat')->get();
        return view('petugas.peminjaman', compact('data'));
    }

    public function approve($id)
    {
        Peminjaman::find($id)->update([
            'status' => 'disetujui'
        ]);

        return back();
    }

    public function tolak($id)
    {
        Peminjaman::find($id)->update([
            'status' => 'ditolak'
        ]);

        return back();
    }
}