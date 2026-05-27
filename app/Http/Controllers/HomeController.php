<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    // Method index WAJIB ada karena route kamu memanggil 'index'
    public function index(): View
    {
        return view('home'); // ← ini langsung menampilkan home.blade.php yang sudah kamu punya
    }
}