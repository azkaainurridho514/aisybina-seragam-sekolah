<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }

        $request->session()->regenerate();

        return response()->json([
            'message'  => 'Selamat datang kembali!',
            'redirect' => '/admin/dashboard',
        ]);
    }
}
