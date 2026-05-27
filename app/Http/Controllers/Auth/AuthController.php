<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Determine if logging in with email or username
        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'Email' : 'Username';

        // Attempt login
        if (Auth::attempt([$loginField => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Additional check for admin role or operator email
            $isAdmin = ($user->role === 'admin') || (strtolower($user->Email) === 'operatorspoorgo88@spoorgo.com');

            // Redirect based on role
            if ($isAdmin) {
                return redirect()->intended('/operator/dashboard');
            }

            return redirect()->intended('/home');
        }

        // If fails, try fallback to lowercase columns just in case the db schema is mixed
        // but based on current restoration, PascalCase is the target.

        return back()->withErrors([
            'username' => 'Identitas atau password salah.',
        ])->onlyInput('username');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
