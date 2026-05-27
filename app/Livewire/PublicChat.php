<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class PublicChat extends Component
{
    public $message = '';

    protected $rules = [
        'message' => 'required|string|max:1000',
    ];

    public function sendMessage()
    {
        $this->validate();

        Chat::create([
            'user_id' => Auth::id(),
            'message' => $this->message,
        ]);

        $this->message = '';
        $this->dispatch('chat-sent'); // Trigger JS to clear input manually if needed
    }



    public function render()
    {
        return view('livewire.public-chat');
    }
}
