<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    /**
     * Show the intermediate redirect page.
     *
     * @return \Illuminate\View\View
     */
    public function redirectPage()
    {
        return view('auth.google-redirect');
    }

    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['email' => 'Unable to login with Google. Please try again.']);
        }

        $existingUser = User::where('google_id', $googleUser->getId())
                            ->orWhere('Email', $googleUser->getEmail())
                            ->first();

        if ($existingUser) {
            // Update existing user with Google ID if not set
            if (!$existingUser->google_id) {
                $existingUser->google_id = $googleUser->getId();
                $existingUser->avatar = $googleUser->getAvatar();
                $existingUser->Email_Verified_At = now();
                $existingUser->save();
            }

            Auth::login($existingUser);
        } else {
            // Create new user
            $newUser = User::create([
                'Full_Name' => $googleUser->getName(),
                'Email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'Email_Verified_At' => now(),
                'PASSWORD' => null, // Password is nullable
                'Username' => 'user_' . Str::random(8), // Generate temporary username
                'role' => 'customer',
                'membership_type' => 'Basic',
                'Is_Active' => true,
            ]);

            Auth::login($newUser);
        }

        return redirect()->intended('/home');
    }
}
