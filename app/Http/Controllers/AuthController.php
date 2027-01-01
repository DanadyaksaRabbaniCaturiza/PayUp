<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('id_user')) {
            if (session('role') === 'admin') {
                return redirect('/admin');
            }
            return redirect('/profile/' . session('id_karyawan'));
        }

        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();

            session([
                'id_user'     => $user->id_user,
                'id_karyawan' => $user->id_karyawan,
                'username'    => $user->username,
                'role'        => $user->role,
            ]);

            if ($user->role === 'admin') {
                return redirect('/admin');
            }

            return redirect("/profile/{$user->id_karyawan}");
        }

        return back()
            ->withErrors(['username' => 'Username atau kata sandi salah!'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function dashboard()
    {
        if (!session('id_user') || session('role') !== 'admin') {
            return redirect('/login');
        }

        $jabatanList = Jabatan::all();
        return view('admin', compact('jabatanList'));
    }
}
