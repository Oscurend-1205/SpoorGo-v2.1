<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\WalletTransaction;

class ScanController extends Controller
{
    public function process(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string'
        ]);

        $qr   = trim($request->qr_code);
        $user = Auth::user();

        // =========================================
        // 1. SCAN TIKET → Format: TIKET|ABC123
        // =========================================
        if (str_starts_with($qr, 'TIKET|')) {
            $ticketCode = substr($qr, 6); // ambil kode setelah "TIKET|"

            $ticket = Ticket::where('code', $ticketCode)
                            ->where('user_id', $user->id)
                            ->first();

            if (!$ticket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ticket not found or does not belong to you.'
                ]);
            }

            if ($ticket->is_used) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ticket has already been used.'
                ]);
            }

            // Tandai tiket sebagai sudah dipakai
            $ticket->is_used = true;
            $ticket->used_at = now();
            $ticket->save();

            return response()->json([
                'success'  => true,
                'message'  => 'Ticket successfully used!',
                'redirect' => route('myticket')
            ]);
        }

        // =========================================
        // 2. TOPUP VIA MERCHANT → Format: TOPUP|MERCHANT01|50000
        // =========================================
        if (str_starts_with($qr, 'TOPUP|')) {
            $parts = explode('|', $qr);

            if (count($parts) !== 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Topup QR Format.'
                ]);
            }

            $amount = (int) $parts[2];

            if ($amount < 10000 || $amount > 5000000) {
                return response()->json([
                    'success' => false,
                    'message' => 'Topup amount not allowed.'
                ]);
            }

            // Tambah saldo user
            $user->wallet_balance += $amount;
            $user->save();

            // Catat transaksi (INI YANG BENAR!)
            WalletTransaction::create([
                'user_id'     => $user->id,
                'amount'      => $amount,
                'type'        => 'topup_merchant',
                'description' => 'Topup via QR Merchant',
                'status'      => 'success',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            return response()->json([
                'success'     => true,
                'message'     => 'Topup successful! +' . number_format($amount, 0, ',', '.'),
                'new_balance' => 'Rp ' . number_format($user->fresh()->wallet_balance, 0, ',', '.')
            ]);
        }

        // =========================================
        // QR TIDAK DIKENALI
        // =========================================
        return response()->json([
            'success' => false,
            'message' => 'QR Code not recognized. Ensure format is correct.'
        ]);
    }

    public function upload(Request $request) 
    {
        try {
            $request->validate([
                'image' => 'required|image|max:10240', // 10MB max
            ]);

            \Illuminate\Support\Facades\Log::info('--- SIMPLIFIED VERTIFICATION UPLOAD ---');
            
            // Create target directory if not exists
            $targetDir = public_path('face');
            if (!\Illuminate\Support\Facades\File::exists($targetDir)) {
                \Illuminate\Support\Facades\File::makeDirectory($targetDir, 0775, true);
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Move file to public/face
            $file->move($targetDir, $filename);
            
            $dbPath = 'face/' . $filename;
            \Illuminate\Support\Facades\Log::info('File saved to: ' . $dbPath);

            // Save to Database using Eloquent
            // Timestamp will be handled automatically by Eloquent now that we added them
            $logEntry = \App\Models\ScanLog::create([
                'user_id'    => Auth::id(),
                'image_path' => $dbPath,
                'qr_result'  => 'Facial/Ticket Verification',
            ]);

            // Broadcast Event
            try {
                event(new \App\Events\NewScanLog([
                    'id' => $logEntry->id,
                    'Full_Name' => Auth::user()->Full_Name ?? 'Unknown',
                    'Email' => Auth::user()->Email ?? '-',
                    'image_path' => $dbPath,
                    'qr_result' => 'Facial/Ticket Verification',
                    'created_at' => now()->toIso8601String(),
                ]));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Broadcast error: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Verifikasi berhasil'
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}