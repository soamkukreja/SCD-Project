<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
     public function showLoginForm()
    {
        return view('login'); // this loads login.blade.php
    }

    public function login(Request $request)
    {
        // Example: simple login logic
        $credentials = $request->only('email', 'password');

        if(auth()->attempt($credentials)) {
            return redirect()->route('home');
        }

        return back()->with('error', 'Invalid credentials');
    }
}
