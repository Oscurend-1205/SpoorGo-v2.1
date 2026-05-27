<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpoorGo!</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    
    <style>
        /* --- Styling Utama Halaman --- */
        body {
            /* Warna latar belakang biru gelap sesuai gambar */
            background-color: #002244; 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden; /* Penting untuk transisi */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }



        /* Container utama blade */
        .spoorgocard {
            width: 100%;
            max-width: 480px; 
            height: 100vh;
            border-radius: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end; /* Posisikan konten di bawah */
            align-items: center;
            padding-bottom: 10vh; 
            box-sizing: border-box;
            /* Untuk transisi menghilang sebelum pindah halaman */
            transition: opacity 0.5s ease-out; 
        }

        /* Konten Gambar */
        .spoorgocard-content {
            flex-grow: 1; /* Konten gambar mengambil sisa ruang atas */
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .spoorgocard-image {
            /* Asumsi 'SpoorGo.png' ada di root public folder, jika tidak, ubah path */
            width: 90%;
            max-width: 400px;
            height: auto;
            /* Animasi floating ringan pada gambar */
            animation: keretaMasuk 3s ease-out forwards; 
            margin-bottom: 120px;
        }

        @keyframes keretaMasuk {
            0% {
                transform: translateX(-150%);
            }
            70% {
                transform: translateX(10px); /* sedikit lewat, seperti kereta mengerem */
            }
            100% {
                transform: translateX(0);
            }
        }
        

        /* --- Lingkaran Navigasi (Tombol) --- */
        .navigation-circle-container {
            position: absolute;
            bottom: 10vh;
            right: 40px; /* jarak dari sisi kiri (bisa diubah sesuai keinginan) */
            width: 150px;
            height: 150px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .navigation-circle {
            width: 60px;
            height: 60px;
            background-color: white;
            border-radius: 50%;
            position: absolute;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.4);
            transition: transform 0.2s ease-in-out;
        }

        .navigation-circle:hover {
            transform: scale(1.1); /* Efek saat dihover */
        }

        /* --- Animasi Ripple (Riak) Keren --- */
        .ripple-outer-1, .ripple-outer-2 {
            content: '';
            position: absolute;
            width: 60px;
            height: 60px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            opacity: 0;
            z-index: 5;
            animation: ripplePulse 2s infinite ease-out;
        }

        .ripple-outer-2 {
            animation-delay: 1s; /* Mulai ripple kedua setengah detik setelah yang pertama */
        }

        @keyframes ripplePulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(2.5);
                opacity: 0;
            }
        }

        /* --- Animasi Transisi Halaman (Paling Keren!) --- */
        .transition-overlay {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background-color: #ff4500; /* Warna transisi (Orange/Merah) */
            z-index: 9999;
            transform: translate(-50%, -50%);
            /* Durasi dan jenis transisi */
            transition: all 0.7s ease-in-out; 
        }

        .transition-overlay.active {
            /* Membuat lingkaran membesar hingga menutupi seluruh layar */
            width: 400vmax; 
            height: 400vmax;
        }
    </style>
</head>
<body>

<div id="spoorgocard" class="spoorgocard">
    <div class="spoorgocard-content">
        <img src="/images/SpoorGo.png" alt="SpoorGo! Logo dan Kereta" class="spoorgocard-image">
    </div>

    <div class="navigation-circle-container">
        <div class="ripple-outer-1"></div>
        <div class="ripple-outer-2"></div>
        
        <div id="nextPageButton" class="navigation-circle">
        </div>
    </div>
</div>

<div id="transitionOverlay" class="transition-overlay"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.getElementById('nextPageButton');
        const overlay = document.getElementById('transitionOverlay');
        const blade = document.getElementById('spoorgocard');
        
        // --- UBAH INI --- Ganti dengan route atau URL halaman selanjutnya
        const targetURL = '{{ route('login') }}'; // Contoh: menggunakan route Laravel ke halaman 'home'
        // Jika Anda tidak menggunakan route Laravel, ganti menjadi: const targetURL = '/halaman-berikutnya';
        // ----------------

        button.addEventListener('click', function() {
            // 1. Matikan klik
            button.style.pointerEvents = 'none';

            // 2. Transisi Keren (Overlay Membesar)
            overlay.classList.add('active');

            // Opsional: Buat konten utama (blade) sedikit memudar
            blade.style.opacity = '0'; 

            // 3. Pindah Halaman setelah animasi transisi selesai (700ms)
            setTimeout(() => {
                window.location.href = targetURL;
            }, 700); // Harus sama dengan durasi transisi CSS (0.7s)
        });
    });
</script>

</body>
</html>