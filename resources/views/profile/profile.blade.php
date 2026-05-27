<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SpoorGo</title>
    
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #153e7e; /* Biru My Ticket / Home */
            --orange: #ea580c;  /* Orange My Ticket / Home */
            --text-main: #0f172a;
            --text-gray: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { background: #f1f5f9; color: var(--text-main); }
        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('{{ asset("images/bgkereta.png") }}');
                background-size: cover; background-position: center; background-attachment: fixed;
            }
        }
        .app-container {
            max-width: 450px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 50px rgba(21, 62, 126, 0.08);
            padding-bottom: 120px;
        }

        /* 1. COVER AREA */
        .cover-wrapper {
            position: relative;
            width: 100%;
            height: 260px;
            background: var(--primary);
        }

        .cover-image {
            width: 100%; height: 100%; object-fit: cover; opacity: 0.8;
            border-bottom-right-radius: 45px; border-bottom-left-radius: 45px;
        }

        .cover-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(21, 62, 126, 0.2), rgba(21, 62, 126, 0.9));
            border-bottom-right-radius: 45px; border-bottom-left-radius: 45px;
        }

        /* 2. PROFILE CARD */
        .main-content { padding: 0 20px; margin-top: -90px; position: relative; z-index: 10; }

        .profile-card {
            background: white; border-radius: 28px; padding: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            display: flex; align-items: center; gap: 18px;
            border: 1px solid rgba(226, 232, 240, 0.5);
        }

        .avatar-box {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, var(--orange), #ff9068);
            color: white; border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; font-weight: 800;
            box-shadow: 0 10px 20px rgba(234, 88, 12, 0.3);
            flex-shrink: 0;
            border: 4px solid white;
        }

        .name-tag { font-size: 19px; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }
        
        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 10px; font-size: 11px; font-weight: 800;
            margin-top: 8px; text-transform: uppercase;
        }
        .badge-premium { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; }
        .badge-basic { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        /* 3. MENU ITEMS */
        .menu-container { margin-top: 28px; }
        .menu-group-label {
            font-size: 12px; font-weight: 800; color: var(--text-gray);
            margin: 0 0 12px 10px; text-transform: uppercase; letter-spacing: 1px;
        }

        .menu-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 14px; border-radius: 20px;
            background: #ffffff; margin-bottom: 12px;
            text-decoration: none; color: var(--text-main);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f1f5f9;
        }

        .menu-item:hover { border-color: #e2e8f0; background: #f8fafc; transform: translateX(6px); }
        .menu-left { display: flex; align-items: center; gap: 16px; }
        .menu-icon-box {
            width: 46px; height: 46px; background: #f8fafc;
            border-radius: 14px; display: flex; align-items: center;
            justify-content: center; color: #94a3b8; font-size: 18px;
        }

        /* 4. SWITCH LANGUAGE */
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer; inset: 0;
            background-color: #e2e8f0; transition: .4s; border-radius: 34px;
        }
        .slider:before {
            position: absolute; content: ""; height: 18px; width: 18px;
            left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--orange); }
        input:checked + .slider:before { transform: translateX(20px); }

        /* ==========================================
            BOTTOM NAV (PERSIS KODE HOME ANDA)
        ========================================== */
        .bottom-nav {
            position: fixed; bottom: 0; left: 50%; transform: translateX(-50%);
            background: #ffffff; padding: 8px 0 12px; z-index: 9999;
            width: 100%; max-width: 450px; 
            border-top: 1px solid #e2e8f0;
            display: grid; grid-template-columns: repeat(5, 1fr);
            box-shadow: 0 -4px 15px rgba(0,0,0,0.05);
        }

        .nav-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px; text-decoration: none; color: #94a3b8; transition: all 0.3s ease;
            position: relative;
        }

        .nav-btn:hover { color: var(--primary); transform: translateY(-3px); }
        .nav-btn.active { color: var(--primary); }
        .nav-btn .icon { font-size: 19px; }
        .nav-btn span { font-size: 9px; font-weight: 600; }

        .promo-circle {
            background: #f1f5f9; width: 24px; height: 24px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: #475569;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ lang: 'EN' }">

<div class="app-container">
    
    <div class="cover-wrapper">
        <img src="{{ asset('images/bukit.jpg') }}" class="cover-image" alt="SpoorGo Cover">
        <div class="cover-overlay"></div>
    </div>

    <main class="main-content">
        
        <div class="profile-card">
            <div class="avatar-box">
                @php
                    $fullName = Auth::user()->Full_Name ?? 'Devia Amanda';
                    $nameParts = explode(' ', trim($fullName));
                    $initials = count($nameParts) >= 2 
                        ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
                        : strtoupper(substr($nameParts[0], 0, 2));
                @endphp
                {{ $initials }}
            </div>
            <div style="flex: 1;">
                <div class="name-tag">{{ strtoupper(Auth::user()->Full_Name ?? 'Devia Amanda Prameswari') }}</div>
                
                @if((Auth::user()->membership_type ?? 'Basic') === 'Premium')
                    <div class="badge badge-premium">
                        <i class="fas fa-crown"></i> Premium Member
                    </div>
                @else
                    <div class="badge badge-basic">
                        <i class="fas fa-user-check"></i> Basic Member
                    </div>
                @endif
            </div>
            <a href="{{ route('profile.detail') }}" style="width: 40px; height: 40px; border-radius: 12px; background: #f1f5f9; display:flex; align-items:center; justify-content:center; color: var(--primary);">
                <i class="fas fa-edit"></i>
            </a>
        </div>

        <div class="menu-container">
            <div class="menu-group-label">Account Settings</div>
            
            <a href="{{ route('profile.change-password') }}" class="menu-item">
                <div class="menu-left">
                    <div class="menu-icon-box"><i class="fas fa-shield-halved"></i></div>
                    <span style="font-weight: 700; font-size: 14px;">Account Security</span>
                </div>
                <i class="fas fa-chevron-right" style="font-size: 12px; color: #cbd5e1;"></i>
            </a>

            <a href="{{ route('spoor.track') }}" class="menu-item">
                <div class="menu-left">
                    <div class="menu-icon-box" style="color: #0ea5e9;"><i class="fas fa-satellite-dish"></i></div>
                    <span style="font-weight: 700; font-size: 14px;">SpoorTrack <small style="background:#e0f2fe; color:#0ea5e9; padding:3px 8px; border-radius:6px; margin-left:8px; font-weight: 800;">LIVE</small></span>
                </div>
                <i class="fas fa-chevron-right" style="font-size: 12px; color: #cbd5e1;"></i>
            </a>

            <div class="menu-item">
                <div class="menu-left">
                    <div class="menu-icon-box"><i class="fas fa-language"></i></div>
                    <span style="font-weight: 700; font-size: 14px;">Language: <span x-text="lang" style="color: var(--orange);"></span></span>
                </div>
                <label class="switch">
                    <input type="checkbox" checked @change="lang = $el.checked ? 'EN' : 'ID'">
                    <span class="slider"></span>
                </label>
            </div>

            <a href="#" class="menu-item" style="margin-top: 24px; border-color: #fee2e2;" onclick="confirmLogout(event)">
                <div class="menu-left">
                    <div class="menu-icon-box" style="background: #fff1f2; color: #ef4444;"><i class="fas fa-power-off"></i></div>
                    <span style="font-weight: 800; color: #ef4444; font-size: 14px;">Logout</span>
                </div>
            </a>
        </div>
    </main>

    <nav class="bottom-nav">
        <a href="{{ route('home') }}" class="nav-btn">
            <i class="fas fa-house icon"></i>
            <span>Home</span>
        </a>
        <a href="#" class="nav-btn">
            <i class="fas fa-train icon"></i>
            <span>Train</span>
        </a>
        <a href="{{ route('public-chat') }}" class="nav-btn">
            <i class="fas fa-comments icon"></i>
            <span>Chat</span>
        </a>
        <a href="{{ route('myticket') }}" class="nav-btn">
            <i class="fas fa-receipt icon"></i>
            <span>My Tickets</span>
        </a>
        <a href="{{ route('profile') }}" class="nav-btn active">
            <i class="fas fa-user icon"></i>
            <span>Profile</span>
        </a>
    </nav>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<script>
    function confirmLogout(e) {
        e.preventDefault();
        if(confirm('Are you sure you want to log out?')) {
            document.getElementById('logout-form').submit();
        }
    }
</script>

</body>
</html>