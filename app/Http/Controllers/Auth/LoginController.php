<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    // =========================
    // SHOW LOGIN FORM
    // =========================

    public function showLoginForm()
    {
        return view('auth.login');
    }


    // =========================
    // LOGIN USER
    // =========================

    public function login(Request $request)
    {

        // VALIDATION

        $credentials = $request->validate([

            'email' => 'required|email',

            'password' => 'required|min:6',

        ]);


        // LOGIN ATTEMPT

        if (Auth::attempt($credentials, $request->remember)) {

            // REGENERATE SESSION

            $request->session()->regenerate();

            // REDIRECT TO HOME PAGE

            return redirect()->route('home');
        }


        // LOGIN FAILED

        return back()->withErrors([

            'email' => 'Invalid Email or Password',

        ])->withInput();
    }


    // =========================
    // LOGOUT USER
    // =========================

    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}