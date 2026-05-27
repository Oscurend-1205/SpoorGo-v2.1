<div wire:poll.3s>
    @foreach($chats as $chat)
        @php
            $isMe = $chat->user_id === auth()->id();
            $initials = strtoupper(substr($chat->user->Full_Name ?? 'U', 0, 2));
        @endphp

        <div class="message-wrapper {{ $isMe ? 'me' : 'other' }}" 
             style="display: flex; gap: 10px; margin-bottom: 20px; {{ $isMe ? 'flex-direction: row-reverse;' : '' }} animation: fadeIn 0.3s ease;">
            
            <div class="avatar" style="width: 35px; height: 35px; background: {{ $isMe ? '#2563eb' : '#64748b' }}; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                {{ $initials }}
            </div>

            <div class="bubble-container" style="max-width: 70%; display: flex; flex-direction: column; {{ $isMe ? 'align-items: flex-end;' : '' }}">
                <span class="sender-name" style="font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px; margin-left: 4px;">
                    {{ $isMe ? 'Anda' : $chat->user->Full_Name }}
                </span>

                <div class="bubble-group" style="position: relative; display: flex; align-items: center; gap: 5px; {{ $isMe ? 'flex-direction: row-reverse' : '' }}">
                    <div class="bubble" style="
                        padding: 10px 14px; 
                        border-radius: 15px; 
                        font-size: 14px; 
                        line-height: 1.4;
                        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
                        {{ $isMe ? 'background: #2563eb; color: white; border-bottom-right-radius: 2px;' : 'background: white; color: #1e293b; border-bottom-left-radius: 2px; border: 1px solid #e2e8f0;' }}
                    ">
                        {{ $chat->message }}
                    </div>

                    @if($isMe)
                        <button wire:click="deleteMessage({{ $chat->id }})" 
                                onclick="confirm('Hapus pesan ini?') || event.stopImmediatePropagation()"
                                class="delete-btn"
                                style="background: none; border: none; color: #ef4444; cursor: pointer; opacity: 0.5; transition: opacity 0.2s; padding: 5px;">
                            <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                        </button>
                    @endif
                </div>
                
                <div class="timestamp" style="font-size: 10px; color: #94a3b8; margin-top: 4px;">
                    {{ $chat->created_at->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                </div>
            </div>
        </div>
    @endforeach

    @if($chats->isEmpty())
        <div class="empty-state" style="text-align: center; margin-top: 100px; color: #94a3b8;">
            <i class="fas fa-comments" style="font-size: 40px; opacity: 0.3;"></i>
            <p style="margin-top: 10px;">Mulai percakapan di SpoorGo!</p>
        </div>
    @endif
    
    <style>
        .delete-btn:hover { opacity: 1 !important; }
    </style>
</div>
