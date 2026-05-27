<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Try login with Email first, then Username
        $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'Email' : 'Username';
        
        if (Auth::attempt([$loginField => $request->username, 'password' => $request->password])) {

            $request->session()->regenerate();
            
            $user = Auth::user();

            // Operator -> dashboard
            if (strtolower($user->Email) === 'operatorspoorgo88@spoorgo.com') {
                return redirect()->route('operator.dashboard');
            }

            // Check face verification setting - jika ON, selalu ke face verification
            $isFaceActive = \Illuminate\Support\Facades\DB::table('settings')->where('key', 'face_verification_active')->value('value');

            if ($isFaceActive == '1') {
                return redirect()->route('face-verification.index');
            }

            return redirect()->intended(route('home'));
        }

        throw ValidationException::withMessages([
            'username' => 'Username/email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}