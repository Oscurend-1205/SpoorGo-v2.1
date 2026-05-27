<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; margin: 0; padding: 0; }
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        .app-container { 
            max-width: 480px; margin: 0 auto; background: #fff; min-height: 100vh; 
            position: relative; box-shadow: 0 0 40px rgba(0,0,0,0.1); 
            overflow-y: auto; overflow-x: hidden;
        }
        @media (min-width: 768px) {
            .app-container {
                border-radius: 0;
                margin: 0 auto;
                height: 100vh;
            }
        }
        /* Toast notification for errors */
        .toast-notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #ef4444;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            animation: slideDown 0.3s ease-out;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateX(-50%) translateY(-20px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
    </style>
    @stack('styles')
    @livewireStyles
</head>
<body>
    @if(session('error'))
        <div class="toast-notification" id="error-toast">
            {{ session('error') }}
        </div>
        <script>
            setTimeout(function() {
                var toast = document.getElementById('error-toast');
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s';
                    setTimeout(function() { toast.remove(); }, 300);
                }
            }, 4000);
        </script>
    @endif

    <div class="app-container">
        @yield('content')
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>

