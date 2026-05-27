<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.dummy');
    }

    public function detail()
    {
        return view('profile.detail');
    }

    public function update(Request $request)
    {
        // ... (existing update logic if any, or create it)
        $user = Auth::user();
        
        $request->validate([
            'Full_Name' => 'required|string|max:255',
            'Phone' => 'nullable|string|max:20',
            // 'email' => 'required|email|unique:users,Email,' . $user->User_ID . ',User_ID', // Disable email update for now
        ]);

        $user->Full_Name = $request->Full_Name;
        $user->Phone = $request->Phone;
        $user->save();

        return redirect()->route('profile.detail')->with('success', 'Profile updated successfully');
    }

    public function upgrade()
    {
        $user = Auth::user();
        $user->membership_type = 'Premium';
        $user->save();

        return redirect()->route('profile')->with('success', 'Selamat! Akun Anda telah diupgrade ke Premium.');
    }
}
