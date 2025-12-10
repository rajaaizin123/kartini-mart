<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Display the login form
     */
    public function index()
    {
        return view('login.index');
    }

    /**
     * Display the login form (alias for index)
     */
    public function showLoginForm()
    {
        return view('login.index');
    }

    public function authenticate(Request $request)
    {
        // Validate input
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Try to authenticate with email or username
        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        $attemptCredentials = [
            $loginField => $credentials['email'],
            'password' => $credentials['password'],
        ];

        // Attempt authentication
        if (!Auth::attempt($attemptCredentials)) {
            return back()->withErrors([
                'email' => 'Email/Username atau password salah.',
            ])->onlyInput('email');
        }

        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        // Get authenticated user
        $user = Auth::user();

        // Redirect to appropriate dashboard based on role
        return match($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'kasir' => redirect()->intended(route('kasir.dashboard')),
            'owner' => redirect()->intended(route('owner.dashboard')),
            'supplier' => redirect()->intended(route('supplier.dashboard')),
            default => redirect()->route('login.index')->withErrors(['email' => 'Role tidak valid.']),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('login.index'));
    }
}
