<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AuthManualcontroller extends Controller
{
    public function index()
    {
        return view('manual-auth.login');
    }
    public function loginProses(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'email.required' => 'email harus di isi',
            'email.email' => 'format email harus benar',
            'password.required' => 'password wajib diisi'
        ]);

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            Alert::alert('anda telah berhasil login', 'succes', 'succes');
            return redirect()->route('dashboard');
        }

        Alert::alert('gagal login', 'username atau password salah', 'error');

        return back();
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Alert::alert('anda telah logout', 'succes', 'succes');
        return redirect()->route('login');
    }
}
