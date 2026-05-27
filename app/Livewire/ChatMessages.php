<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Chat;
use Illuminate\Support\Facades\Auth;

class ChatMessages extends Component
{
    protected $listeners = ['chat-sent' => '$refresh'];

    public function deleteMessage($chatId)
    {
        $chat = Chat::find($chatId);

        if ($chat && $chat->user_id === Auth::id()) {
            $chat->delete();
        }
    }

    public function render()
    {
        $chats = Chat::with('user')->latest()->take(50)->get()->reverse();
        return view('livewire.chat-messages', compact('chats'));
    }
}
