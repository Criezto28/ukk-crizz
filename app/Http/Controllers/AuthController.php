<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('user_id', $user->id);
            Session::put('role', $user->role);

            if ($user->role == 'admin') {return redirect('/admin');}
            elseif ($user->role == 'petugas'){return redirect('/petugas');}
            else {return redirect('/peminjam');}
        }
        return back()->with('error', 'Login Gagal');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}
