<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OtpCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter; 
use App\Mail\OtpMail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    // 1. Show Form Email
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = $request->email;

        // Rate Limiting: 3 attempts per hour per email
        $key = 'otp-limit:' . $email;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "Terlalu banyak permintaan. Coba lagi dalam $seconds detik."]);
        }
        RateLimiter::hit($key, 3600); // 1 hour decay

        // Check user
        $user = User::where('Email', $email)->first();
        if (!$user) {
            // Security: Don't reveal email existence too explicitly? 
            // User requested check logic. Usually we say "If email exists..."
            // For this app, let's just return success message even if invalid to prevent enumeration, or error IF dev prefers.
            // Requirement says: "Cek apakah email tersebut ada... Jika ada -> generate".
            // Let's stick to returning back with generic message or error if not found? 
            // User requirement #1: "Cek apakah email ada di tabel user".
            // Let's error if not found for better UX in this internal/student project context.
            return back()->withErrors(['email' => 'Email tidak ditemukan di sistem kami.']);
        }

        // Generate OTP
        $otp = strtoupper(Str::random(6)); // Or numeric: rand(100000, 999999)
        // User said "6 digit random", usually numeric is easier for OTP.
        $otp = (string) rand(100000, 999999);

        // Save OTP
        OtpCode::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Send Email
        try {
            Mail::to($email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }

        // Redirect to verify page with email in session or query param
        return redirect()->route('password.verify', ['email' => $email])->with('success', 'Kami telah mengirimkan kode OTP ke email Anda. Kode berlaku selama 10 menit.');
    }

    // 3. Show Verify Form
    public function showVerifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.verify-otp', compact('email'));
    }

    // 4. Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $otpRecord = OtpCode::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kadaluarsa.']);
        }

        // Valid OTP -> Proceed to Reset
        // We can use a signed URL or session token to authorize the next step safe from tampering.
        // For simplicity: Pass a token or just redirect with session.
        // Let's store "verified_email" in session.
        session(['verified_email' => $request->email]);

        // Delete OTP to prevent reuse?
        // $otpRecord->delete(); // Keep it or delete. Safe to delete.
        $otpRecord->delete();

        return redirect()->route('password.reset.form');
    }

    // 5. Show Reset Form
    public function showResetForm()
    {
        if (!session('verified_email')) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Silakan verifikasi OTP terlebih dahulu.']);
        }
        return view('auth.reset-password');
    }

    // 6. Reset Password
    public function resetPassword(Request $request)
    {
        if (!session('verified_email')) {
            return redirect()->route('password.forgot');
        }

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = session('verified_email');
        $user = User::where('Email', $email)->first();

        if ($user) {
            $user->PASSWORD = Hash::make($request->password);
            $user->save();
        }

        session()->forget('verified_email');

        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login.');
    }
}
