<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_login')) return redirect('/movies');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if ($request->username == 'aldmic' && $request->password == '123abc123') {
            session(['is_login' => true, 'username' => $request->username]);
            return redirect('/movies');
        }

        return back()->with('error', 'Invalid username or password');
    }

    public function logout()
    {
        session()->forget('is_login');
        return redirect('/');
    }
}
