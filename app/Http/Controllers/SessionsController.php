<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SessionsController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function store(Request $request)
    {
        // VALIDATION
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Authentication passed, redirect to the dashboard or home page
            return redirect('/')->with('success', 'Login successful! Welcome back to Idea!');
        }

        //AUTHENTICATION FAILED
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function destroy()
    {
        //LOGOUT
        Auth::logout();
        return redirect('/')->with('success', 'You have been logged out successfully!');
    }
}
