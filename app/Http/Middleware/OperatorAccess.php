<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OperatorAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $email = strtolower(Auth::user()->Email ?? Auth::user()->attributes['Email'] ?? '');

        if ($email !== 'operatorspoorgo88@spoorgo.com') {
            return redirect()->route('home')->with('error', 'Akses ditolak. Hanya untuk operator.');
        }

        return $next($request);
    }
}