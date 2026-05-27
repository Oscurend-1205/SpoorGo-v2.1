<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequireFaceVerification
{
    public function handle(Request $request, Closure $next)
    {
        // Check Global Toggle
        $isFaceActive = DB::table('settings')->where('key', 'face_verification_active')->value('value');
        
        // Jika OFF, bypass
        if ($isFaceActive != '1') {
            return $next($request);
        }

        // Jika user authenticated
        if (Auth::check()) {
            $user = Auth::user();
            
            // Operator tidak perlu verifikasi
            if (strtolower($user->Email) === 'operatorspoorgo88@spoorgo.com' || $user->role === 'admin') {
                return $next($request);
            }
            
            // Jika belum ada foto, redirect ke upload
            if (!$user->face_photo) {
                return redirect()->route('face-verification.index');
            }
        }

        return $next($request);
    }
}
