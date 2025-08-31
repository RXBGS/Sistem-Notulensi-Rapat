<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function authenticated(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect('dashboard');
        }

        return back()->withErrors([
            'loginError' => 'Email Atau Password Salah'
        ]);
    }

    public function logout(){
        Auth::logout();

        return redirect('/admin/login');
    }
}
