<div class="chat-container" style="display: flex; flex-direction: column; height: 100vh; overflow: hidden; background: #f8fafc;">
    
    <div class="chat-header" style="padding: 15px; background: #fff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 10px;">
        <div style="width: 10px; height: 10px; background: #22c55e; border-radius: 50%; animate: pulse 2s infinite;"></div>
        <span style="font-weight: 600; color: #1e293b;">Public Room Chat</span>
    </div>

    <div id="chat-messages" class="chat-content" style="flex: 1; overflow-y: auto; padding: 20px;">
        
        <livewire:chat-messages />
        
        <div id="scroll-anchor"></div>
    </div>

    <div class="input-area" style="padding: 15px; background: white; border-top: 1px solid #e2e8f0;">
        <form wire:submit.prevent="sendMessage" id="chat-form" style="display: flex; gap: 10px; align-items: flex-end;">
            <textarea 
                id="chat-textarea"
                wire:model.defer="message" 
                placeholder="Tulis pesan ke semua pengguna..." 
                style="flex: 1; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px 15px; outline: none; transition: border 0.3s; resize: none; max-height: 120px;"
                rows="1"
            ></textarea>
            
            <button type="submit" class="send-btn" style="background: #2563eb; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
                <i class="fas fa-paper-plane" wire:loading.remove wire:target="sendMessage"></i>
                <div wire:loading wire:target="sendMessage" class="loader-small"></div>
            </button>
        </form>
    </div>

    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .loader-small { border: 2px solid #f3f3f3; border-top: 2px solid #2563eb; border-radius: 50%; width: 15px; height: 15px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .send-btn:hover { transform: scale(1.05); background: #1d4ed8; }
        .send-btn:active { transform: scale(0.95); }
    </style>

    <script>
        document.addEventListener('livewire:load', function () {
            const textarea = document.getElementById('chat-textarea');
            const chatMessages = document.getElementById('chat-messages');
            const scrollAnchor = document.getElementById('scroll-anchor');

            // 1. Auto Scroll Function
            function scrollToBottom(behavior = 'smooth') {
                scrollAnchor.scrollIntoView({ behavior: behavior });
            }

            // Scroll ke bawah saat pertama kali load
            setTimeout(() => scrollToBottom('auto'), 100);

            // 2. Auto-resize Textarea & Enter to Send
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if (this.value.trim() !== '') {
                        @this.sendMessage(); // Memanggil fungsi Livewire
                        this.style.height = 'auto'; // Reset height
                    }
                }
            });

            // 3. Listen to Livewire Updates
            Livewire.hook('message.processed', (message, component) => {
                // Hanya scroll jika user sedang berada di dekat bagian bawah
                // (agar tidak mengganggu user yang sedang membaca pesan lama)
                const threshold = 150;
                const position = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight;
                
                if (position < threshold) {
                    scrollToBottom('smooth');
                }
            });
        });
    </script>
</div>