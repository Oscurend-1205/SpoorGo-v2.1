<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class WalletCard extends Component
{
    public $balance = 0;
    public $isInfinite = false;

    public function mount()
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Akun khusus mahasiswa@gmail.com mendapat saldo infiniti
            if ($user->Email === 'mahasiswa@gmail.com' || $user->email === 'mahasiswa@gmail.com') {
                $this->isInfinite = true;
                $this->balance = PHP_INT_MAX;
            } else {
                $this->balance = $user->balance ?? 0;
            }
        }
    }

    public function scanQr()
    {
        return redirect()->route('wallet.scan'); // atau buka modal kamera
    }

    public function topUp()
    {
        return redirect()->route('wallet.topup');
    }

    public function history()
    {
        return redirect()->route('wallet.history');
    }

    public function render()
    {
        return view('livewire.wallet-card');
    }
}