<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class FaceVerificationController extends Controller
{
    public function index()
    {
        // Cek apakah face verification aktif
        $isFaceActive = DB::table('settings')->where('key', 'face_verification_active')->value('value');
        
        // Jika face verification tidak aktif, langsung ke home
        if ($isFaceActive != '1') {
            return redirect()->route('home');
        }

        // Selalu tampilkan halaman verifikasi (tidak cek face_photo lagi)
        return view('auth.face_verification');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:10240', // Changed to 'image' and increased max size
        ]);

        try {
            $user = Auth::user();
            $file = $request->file('image');
            
            // Generate unique filename
            $filename = 'face_' . $user->User_ID . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Ensure directory exists
            $path = public_path('face');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            // Store the file
            $file->move($path, $filename);

            // Update user's face_photo column
            $user->face_photo = 'face/' . $filename;
            $user->save();

            // Log ke scan_logs agar tampil di halaman Ethical Use / Scan Logs
            DB::table('scan_logs')->insert([
                'user_id' => $user->User_ID,
                'image_path' => 'face/' . $filename,
                'qr_result' => 'PENDING',
                'type' => 'FACE',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Return JSON for the JS frontend
            return response()->json([
                'success' => true,
                'redirect' => route('home'),
                'message' => 'Verifikasi berhasil!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }
}
