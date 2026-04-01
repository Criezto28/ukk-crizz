<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Peminjam\PeminjamanController;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjaman;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AuthController::class, ('loginForm')]);
Route::post('/login', [AuthController::class, ('login')]);
Route::get('/logout', [AuthController::class, ('logout')]);

//ADMIN
Route::get('/admin', function () {if (session('role') != 'admin') return redirect('/');
        return view('admin.dashboard');
    });
    
//ADMIN CRUD USER
Route::get('/admin/user', [UserController::class, 'index']);
Route::get('/admin/user/create', [UserController::class, 'create']);
Route::post('/admin/user/store', [UserController::class, 'store']);
Route::get('/admin/user/edit/{id}', [UserController::class, 'edit']);
Route::post('/admin/user/update/{id}', [UserController::class, 'update']);
Route::get('/admin/user/delete/{id}', [UserController::class, 'delete']);
// ADMIN CRUD KATEGORI
Route::get('/admin/kategori', [KategoriController::class, 'index']);
Route::get('/admin/kategori/create', [KategoriController::class, 'create']);
Route::post('/admin/kategori/store', [KategoriController::class, 'store']);
Route::get('/admin/kategori/edit/{id}', [KategoriController::class, 'edit']);
Route::post('/admin/kategori/update/{id}', [KategoriController::class, 'update']);
Route::get('/admin/kategori/delete/{id}', [KategoriController::class, 'delete']);
// ADMIN CRUD ALAT
Route::get('/admin/alat', [AlatController::class, 'index']);
Route::get('/admin/alat/create', [AlatController::class, 'create']);
Route::post('/admin/alat/store', [AlatController::class, 'store']);
Route::get('/admin/alat/edit/{id}', [AlatController::class, 'edit']);
Route::post('/admin/alat/update/{id}', [AlatController::class, 'update']);
Route::get('/admin/alat/delete/{id}', [AlatController::class, 'delete']);

// PETUGAS
Route::get('/petugas', function () {if (session('role') != 'petugas') return redirect('/');
        return view('petugas.dashboard');
    });
Route::get('/petugas/peminjaman', [PetugasPeminjaman::class, 'index']);
Route::get('/petugas/approve/{id}', [PetugasPeminjaman::class, 'approve']);
Route::get('/petugas/tolak/{id}', [PetugasPeminjaman::class, 'tolak']);

// PEMINJAMAN
Route::get('/peminjam', function () {if (session('role') != 'peminjam') return redirect('/');
        return view('peminjam.dashboard');
    });
Route::get('/peminjam/create', [PeminjamanController::class, 'create']);
Route::get('/peminjam/store/{id}', [PeminjamanController::class, 'store']);
Route::get('/peminjam/index', [PeminjamanController::class, 'index']);