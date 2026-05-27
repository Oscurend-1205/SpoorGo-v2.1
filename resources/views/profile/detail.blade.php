<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Detail | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        :root {
            --primary: #154689;
            --primary-light: #2563eb;
            --primary-soft: #f0f7ff;
            --text-dark: #0f172a;
            --text-gray: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
            --danger: #ef4444;
            --shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body { 
            background: #f8fafc; 
            color: var(--text-dark); 
            min-height: 100vh;
        }

        /* Container tetap konsisten dengan halaman lain */
        .app-container {
            max-width: 480px;
            margin: 0 auto;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            background: white;
            box-shadow: 0 0 30px rgba(0,0,0,0.05);
            padding-bottom: 40px;
        }

        @media (min-width: 768px) {
            body {
                background-image: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.7)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
            }
            .app-container {
                margin: 0 auto;
                border-radius: 0px; /* Sesuai struktur awal agar seragam */
            }
        }

        /* 1. Header & Navigation */
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 28px;
            gap: 16px;
        }
        .back-btn {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(21, 70, 137, 0.2);
        }
        .back-btn:hover { transform: translateX(-3px); background: var(--primary-light); }
        .back-btn:active { transform: scale(0.9); }
        
        .page-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* 2. Typography */
        .section-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 6px;
        }
        .section-desc {
            font-size: 13px;
            color: var(--text-gray);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        /* 3. Improved Cards */
        .info-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: border 0.3s ease;
        }
        .info-card:hover { border-color: var(--primary); }
        
        .label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }
        .value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Interactive Edit Button */
        .btn-edit {
            padding: 6px 16px;
            border: 1.5px solid var(--primary);
            border-radius: 20px;
            background: white;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-edit:hover { background: var(--primary); color: white; }
        .btn-edit:active { transform: scale(0.92); }

        /* Modernized Large Card */
        .large-card {
            background: #1e293b; /* Dark Slate */
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 30px;
            color: white;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);
        }
        .large-field { margin-bottom: 18px; }
        .large-field:last-child { margin-bottom: 0; }
        .large-field .label { color: #94a3b8; }
        .large-value {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 4px;
            letter-spacing: 0.5px;
        }

        /* 4. Action Buttons (Interactive) */
        .action-area {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .btn-add-info {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(21, 70, 137, 0.15);
        }
        .btn-add-info:hover { background: var(--primary-light); box-shadow: 0 6px 15px rgba(21, 70, 137, 0.25); }
        .btn-add-info:active { transform: scale(0.98); }

        .btn-delete {
            width: 100%;
            background: white;
            color: var(--danger);
            padding: 15px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            border: 1.5px solid #fee2e2;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-delete:hover { background: #fff1f1; border-color: var(--danger); }
        .btn-delete:active { transform: scale(0.98); }

        /* Modal Styles */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5);
            z-index: 10000; display: flex; align-items: flex-end; justify-content: center;
            backdrop-filter: blur(3px);
        }
        .bottom-sheet {
            background: white; width: 100%; max-width: 480px;
            border-radius: 24px 24px 0 0; padding: 28px 20px;
            animation: slideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        
        .bottom-sheet h3 { font-size: 18px; font-weight: 800; margin-bottom: 20px; color: var(--text-dark); }
        
        .input-field {
            width: 100%; padding: 14px; border: 1.5px solid var(--border); border-radius: 12px;
            margin-bottom: 20px; font-size: 15px; transition: all 0.3s ease;
        }
        .input-field:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 4px rgba(21, 70, 137, 0.1); }
        
        .btn-save {
            width: 100%; padding: 16px; background: var(--primary); color: white;
            border: none; border-radius: 12px; font-weight: 700; cursor: pointer;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="profileApp()" x-cloak>

<div class="app-container">
    
    <div class="header">
        <a href="javascript:history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="page-title">Account Detail</div>
    </div>

    <div class="section-title">Personal Information</div>
    <div class="section-desc">
        Keep your data up to date to ensure a smooth booking process and travel experience.
    </div>

    <div class="info-card">
        <div>
            <div class="label">Phone Number</div>
            <div class="value">************307</div>
        </div>
        <button @click="openEdit('phone')" class="btn-edit">Edit</button>
    </div>

    <div class="info-card">
        <div>
            <div class="label">Email</div>
            <div class="value">{{ Auth::user()->Email ?? 'de*******8@gmail.com' }}</div>
        </div>
        <button @click="openEdit('email')" class="btn-edit">Edit</button>
    </div>

    <div class="info-card">
        <div style="display:flex; gap: 30px;">
            <div>
                <div class="label">ID Type</div>
                <div class="value">KTP</div>
            </div>
            <div>
                <div class="label">ID Number</div>
                <div class="value">**************000</div>
            </div>
        </div>
        <button @click="openEdit('id_card')" class="btn-edit">Edit</button>
    </div>

    <div class="large-card">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div class="large-field" style="margin-bottom: 0;">
                <div class="label">Full Name</div>
                <div class="large-value">{{ Auth::user()->Full_Name ?? 'DEVIA AMANDA PRAMESWARI' }}</div>
            </div>
            <button @click="openEdit('Full_Name')" class="btn-edit" style="background: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.3); padding: 8px 18px;">Edit</button>
        </div>
        
        <div style="display:flex; justify-content: space-between; align-items: flex-end;">
            <div class="large-field">
                <div class="label">Gender</div>
                <div class="value" style="color:white">Female</div>
            </div>
            <div class="large-field" style="text-align: right;">
                <div class="label">Date of Birth</div>
                <div class="value" style="color:white">15 December 2004</div>
            </div>
        </div>
    </div>

    <div class="action-area">
        <button class="btn-add-info">APPLY CHANGES</button>
        <button class="btn-delete" @click="if(confirm('Are you sure you want to delete your account?')) alert('Request sent')">DELETE ACCOUNT</button>
    </div>

    <template x-if="editing">
        <div class="modal-overlay" @click="editing = null">
            <div class="bottom-sheet" @click.stop>
                <h3 x-text="'Edit ' + editing.replace('_', ' ')"></h3>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <template x-if="editing === 'Full_Name'">
                        <input type="text" name="Full_Name" class="input-field" placeholder="Enter your full name" value="{{ Auth::user()->Full_Name ?? '' }}">
                    </template>
                    <template x-if="editing === 'phone'">
                        <input type="text" name="Phone" class="input-field" placeholder="Enter new phone number" value="{{ Auth::user()->Phone ?? '' }}">
                    </template>

                    <template x-if="editing === 'email'">
                        <input type="email" name="Email" class="input-field" placeholder="Enter new email address" value="{{ Auth::user()->Email ?? '' }}">
                    </template>

                    <template x-if="editing === 'id_card'">
                        <div>
                            <select name="id_type" class="input-field">
                                <option value="KTP">KTP</option>
                                <option value="Passport">Passport</option>
                            </select>
                            <input type="text" name="id_number" class="input-field" placeholder="Enter ID number">
                        </div>
                    </template>

                    <button type="submit" class="btn-save">Save Changes</button>
                </form>
            </div>
        </div>
    </template>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function profileApp() {
        return {
            editing: null,
            init() {
                @if(session('success'))
                    alert("{{ session('success') }}");
                @endif
            },
            openEdit(type) {
                this.editing = type;
            }
        }
    }
</script>
</body>
</html>