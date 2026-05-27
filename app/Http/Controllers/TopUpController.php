<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TopUpHistory;

class TopUpController extends Controller
{
    /**
     * Show the top up options page.
     * IMPORTANT: Never redirect here to avoid redirect loops.
     */
    public function index()
    {
        return view('wallet.topup');
    }

    /**
     * Show the debit card top up form.
     */
    public function showDebit()
    {
        return view('wallet.debit');
    }

    /**
     * Process the dummy debit card top up.
     */
    public function processDebit(Request $request)
    {
        $request->validate([
            'card_number' => 'required|string|min:16|max:19',
            'card_holder' => 'required|string|max:100',
            'expiry_date' => 'required|string|regex:/^\d{2}\/\d{2}$/',
            'cvv' => 'required|string|size:3',
            'amount' => 'required|numeric|min:10000|max:10000000',
        ], [
            'card_number.min' => 'Card number must be at least 16 digits.',
            'card_number.max' => 'Card number must be at most 19 characters.',
            'expiry_date.regex' => 'Expiry date must be in MM/YY format.',
            'cvv.size' => 'CVV must be exactly 3 digits.',
            'amount.min' => 'Minimum top up is Rp 10.000.',
            'amount.max' => 'Maximum top up is Rp 10.000.000.',
        ]);

        $user = Auth::user();
        $amount = (int) $request->amount;

        try {
            DB::transaction(function () use ($user, $amount) {
                // Update user balance
                $user->balance += $amount;
                $user->save();

                // Create top up history record
                TopUpHistory::create([
                    'user_id' => $user->User_ID,
                    'amount' => $amount,
                    'payment_method' => 'debit_card',
                    'status' => 'success',
                ]);
            });

            return redirect()->route('home')->with('success', 'Top up berhasil! Saldo Anda telah ditambahkan Rp ' . number_format($amount, 0, ',', '.'));
        } catch (\Exception $e) {
            return back()->with('error', 'Top up gagal. Silakan coba lagi.')->withInput();
        }
    }
}
