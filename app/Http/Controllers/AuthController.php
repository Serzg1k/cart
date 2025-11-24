<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show simple login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login POST request
    public function login(Request $request)
    {
        // Validate basic credentials
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Try to authenticate user
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session to prevent fixation
            $request->session()->regenerate();

            // Redirect to home page
            return redirect()->intended(route('products.index'));
        }

        // On failure return back with error
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout(); // Log out current user

        // Invalidate and regenerate session token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to home page
        return redirect()->route('products.index');
    }
}
