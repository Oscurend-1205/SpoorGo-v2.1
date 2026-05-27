<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider; 

class RegisterController extends Controller
{
    
    public function register(Request $request)
    {
        // 1. Validasi Input (Tidak ada perubahan)
        $request->validate([
            'username' => 'required|string|max:255|unique:users,Username', 
            'full_name' => 'required|string|max:255', 
            'phone' => 'nullable|string|max:15', 
            'email' => 'required|string|email|max:255|unique:users,Email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat Pengguna (User) (Tidak ada perubahan)
        $user = User::create([
            'Username' => $request->username,
            'Full_Name' => $request->full_name,
            'Email' => $request->email,
            'Phone' => $request->phone,
            'PASSWORD' => Hash::make($request->password), 
            'role' => 'customer',
            'Created_At' => now(), 
            'Is_Active' => 1,
        ]);

        // 3. HAPUS LOGIN OTOMATIS
        // Auth::login($user); // ❌ Hapus atau komentari baris ini

        // 4. Arahkan pengguna ke halaman LOGIN
        return redirect()->route('login')->with('status', 'Registration successful! Please login with your account.');
    }
}