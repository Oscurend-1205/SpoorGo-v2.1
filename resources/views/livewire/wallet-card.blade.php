<div style="background: white; border-radius: 16px; padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-bottom: 24px;">
    
    <!-- Top Part -->
    <div style="padding: 20px; display: flex;">
        
        <!-- Left Side: SpoorGo Pay -->
        <div style="flex: 1; border-right: 1px solid #f3f4f6; padding-right: 16px; display: flex; flex-direction: column; justify-content: center;">
            <div style="font-size: 14px; font-weight: 700; color: #1f2937; margin-bottom: 12px;">SpoorGo Pay</div>
            
            @if($isInfinite)
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div style="font-size: 28px; font-weight: 800; background: linear-gradient(135deg, #f59e0b, #ef4444, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; animation: pulse-infinite 2s ease-in-out infinite;">
                        ∞
                    </div>
                    <div style="font-size: 12px; font-weight: 700; color: #f59e0b; letter-spacing: 0.5px;">
                        UNLIMITED
                    </div>
                </div>
                <style>
                    @keyframes pulse-infinite {
                        0%, 100% { transform: scale(1); opacity: 1; }
                        50% { transform: scale(1.15); opacity: 0.85; }
                    }
                </style>
            @elseif($balance > 0)
                <div style="font-size: 18px; font-weight: 800; color: #1f2937;">
                    Rp {{ number_format($balance) }}
                </div>
            @else
                <button wire:click="topUp" style="padding: 8px 12px; background: white; border: 1px solid #3b82f6; color: #3b82f6; border-radius: 20px; font-size: 11px; font-weight: 600; cursor: pointer;">
                    SpoorGo! Pay Activation
                </button>
            @endif
        </div>

        <!-- Right Side: Actions -->
        <div style="flex: 1.2; padding-left: 16px; display: flex; justify-content: space-around; align-items: center;">
            
            <!-- Scan -->
            <button wire:click="scanQr" style="background: none; border: none; display: flex; flex-direction: column; align-items: center; gap: 6px; cursor: pointer;">
                <div style="color: #3b82f6; font-size: 20px;">
                    <i class="fas fa-expand"></i>
                </div>
                <span style="font-size: 11px; font-weight: 600; color: #374151;">Scan</span>
            </button>

            <!-- Top Up -->
            <button wire:click="topUp" style="background: none; border: none; display: flex; flex-direction: column; align-items: center; gap: 6px; cursor: pointer;">
                <div style="color: #3b82f6; font-size: 20px;">
                    <i class="fas fa-wallet"></i>
                </div>
                <span style="font-size: 11px; font-weight: 600; color: #374151;">Top Up</span>
            </button>

            <!-- History -->
            <button wire:click="history" style="background: none; border: none; display: flex; flex-direction: column; align-items: center; gap: 6px; cursor: pointer;">
                <div style="color: #9ca3af; font-size: 20px;">
                    <i class="fas fa-history"></i>
                </div>
                <span style="font-size: 11px; font-weight: 600; color: #9ca3af;">History</span>
            </button>

        </div>
    </div>

    <!-- Bottom Part (Footer) -->
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; border-top: 1px solid #f3f4f6;">
        <div style="font-size: 12px; font-weight: 600; color: #fbbf24;">
            0 SpoorGo! Poin
        </div>
        <a href="#" style="font-size: 11px; font-weight: 600; color: #3b82f6; text-decoration: none; display: flex; align-items: center; gap: 4px;">
            Become a Basic Member <i class="fas fa-chevron-circle-right"></i>
        </a>
    </div>

</div>