<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    Public function Login()
    {
        return view('Login');
    }

        public function masuk(Request $request)
    {
        $valid = $request->validate([
            "username" => "required",
            "password" => "required"
        ]);
        
        if (Auth::attempt($valid)) {

            $user = Auth::user();
            $role = $user->role;

            return match ($role) {
                'Anggota' => redirect('/Dashboard-anggota'),
                'Petugas'       => redirect('/Dashboard-petugas'),
                'KepalaPerpustakaan'     => redirect('/Dashboard-kepala'),
                default       => back(),
            };
        }

        return back();
    }

    public function Regist()
    {
        return view('Regist');
    }

    public function register(Request $request){
        // dd($request);
        $v = $request->validate([
            'username' => "required",
            'email'   => "required|email",
            'password' => "required",
            'no_telephone' => "nullable",
            'role' => "nullable"
        ]);

        $v['password'] = Hash::make($request->password);
        User::create($v);

        return Redirect('/Login');
    }

        public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
