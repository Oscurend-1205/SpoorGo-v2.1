<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo - Public Chat</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #153e7e;
            --orange: #ea580c;
            --bg-body: #f1f5f9;
            --text-main: #0f172a;
            --white: #ffffff;
            --gray-light: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            height: 100vh;
            overflow: hidden; /* Prevent body scroll, handle inside app-container */
            margin: 0; padding: 0;
        }
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }

        .app-container {
            max-width: 480px; /* Standardized width */
            margin: 0 auto;
            background: var(--white);
            height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* HEADER */
        .chat-header {
            background: var(--primary);
            color: white;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
            z-index: 50;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header-title { font-size: 18px; font-weight: 700; }
        .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .online-status { font-size: 12px; font-weight: 600; background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; }

        /* CHAT AREA */
        .chat-content {
            flex: 1;
            background: #f8fafc;
            overflow-y: auto;
            padding: 20px;
            padding-bottom: 20px; /* Padding for bottom spacing */
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Message Bubbles - Vanilla CSS */
        .message-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            width: 100%;
        }
        .message-wrapper.me { flex-direction: row-reverse; }
        
        .avatar {
            width: 32px; height: 32px;
            background: #cbd5e1;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: bold; color: white;
            flex-shrink: 0;
        }

        .bubble-container {
            max-width: 80%;
            display: flex; flex-direction: column;
        }
        .message-wrapper.me .bubble-container { align-items: flex-end; }

        .sender-name { font-size: 11px; color: #64748b; margin-bottom: 4px; margin-left: 4px; }
        
        .bubble {
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            word-wrap: break-word;
        }
        
        .bubble.me {
            background: var(--primary);
            color: white;
            border-top-right-radius: 2px;
        }
        
        .bubble.other {
            background: white;
            color: #1e293b;
            border: 1px solid var(--gray-light);
            border-top-left-radius: 2px;
        }

        .timestamp {
            font-size: 10px; color: #94a3b8; margin-top: 4px;
        }
        .message-wrapper.me .timestamp { text-align: right; margin-right: 2px; }

        /* INPUT AREA */
        .input-area {
            background: white;
            border-top: 1px solid var(--gray-light);
            padding: 12px 16px;
            flex-shrink: 0;
            z-index: 40;
        }
        .input-form { display: flex; align-items: flex-end; gap: 10px; }
        
        .styled-input {
            flex: 1;
            background: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            outline: none;
            resize: none;
            max-height: 100px;
            font-family: inherit;
        }
        .styled-input:focus { background: #e2e8f0; }

        .send-btn {
            width: 42px; height: 42px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            transition: background 0.2s;
        }
        .send-btn:hover { background: #1e3a8a; }
        .send-btn:disabled { opacity: 0.5; cursor: not-allowed; }

        /* BOTTOM NAV */
        .bottom-nav {
            background: #ffffff; 
            padding: 8px 0 12px;
            border-top: 1px solid #e2e8f0;
            display: grid; grid-template-columns: repeat(5, 1fr);
            flex-shrink: 0;
            z-index: 50;
            width: 100%; /* Follow container width */
        }
        .nav-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px; text-decoration: none; color: #94a3b8; transition: all 0.2s;
        }
        .nav-btn.active { color: var(--primary); }
        .nav-btn .icon { font-size: 18px; }
        .nav-btn span { font-size: 10px; font-weight: 600; }

    </style>
</head>
<body>

<div class="app-container">
    
    <!-- Header -->
    <header class="chat-header">
        <a href="{{ route('home') }}" class="back-btn"><i class="fas fa-chevron-left"></i></a>
        <div class="header-title">Public Chat</div>
        <div class="online-status"><i class="fas fa-circle" style="font-size:8px; color:#4ade80; margin-right:4px;"></i> Online</div>
    </header>

    <!-- Chat Content & Input (Livewire) -->
    @livewire('public-chat')

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('home') }}" class="nav-btn">
            <i class="fas fa-house icon"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-train icon"></i>
            <span>Train</span>
        </a>
        <a href="{{ route('public-chat') }}" class="nav-btn active">
            <i class="fas fa-comments icon"></i>
            <span>Chat</span>
        </a>
        <a href="{{ route('myticket') }}" class="nav-btn">
            <i class="fas fa-receipt icon"></i>
            <span>My Tickets</span>
        </a>
        <a href="{{ route('profile') }}" class="nav-btn">
            <i class="fas fa-user icon"></i>
            <span>Profile</span>
        </a>
    </nav>

</div>

@livewireScripts
</body>
</html>
