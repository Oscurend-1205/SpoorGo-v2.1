# 🚆 SpoorGo v2.1

**SpoorGo** adalah aplikasi web pemesanan tiket kereta api berbasis **Laravel 12** yang dirancang untuk memberikan pengalaman perjalanan kereta yang modern, cepat, dan aman. Aplikasi ini menyediakan fitur lengkap mulai dari pencarian jadwal, pemesanan tiket, pembayaran digital, hingga verifikasi identitas menggunakan teknologi face verification.

---

## ✨ Fitur Utama

### 🎫 Pemesanan Tiket
- Pencarian jadwal kereta berdasarkan rute dan tanggal
- Dukungan tiga jenis kereta: **Antar Kota**, **Lokal**, dan **Commuter**
- Pemilihan kursi interaktif dengan ketersediaan real-time
- Proses checkout dan invoice digital

### 💳 E-Wallet (SpoorPay)
- Top-up saldo melalui metode debit
- Riwayat transaksi lengkap
- Scan QR code untuk pembayaran cepat

### 🔐 Autentikasi & Keamanan
- Registrasi dan login standar (email & password)
- **Google OAuth** — login menggunakan akun Google via Laravel Socialite
- **Face Verification** — verifikasi wajah sebagai lapisan keamanan tambahan (dapat diaktifkan/nonaktifkan oleh operator)
- **OTP (One-Time Password)** — pemulihan password melalui kode OTP via email

### 👤 Profil Pengguna
- Manajemen profil dan data pribadi
- Sistem keanggotaan (membership upgrade)
- Riwayat tiket yang telah dibeli

### 💬 Public Chat
- Fitur obrolan publik real-time menggunakan **Laravel Reverb** (WebSocket)

### 📊 Dashboard Operator
- Manajemen jadwal kereta (CRUD)
- Manajemen stasiun dan master stasiun
- Manajemen data kereta (train management)
- Konfigurasi kursi per jadwal
- Monitoring scan logs dan ethical use
- Toggle fitur face verification
- Manajemen pengguna dan saldo

### 🗺️ Spoor Track
- Fitur pelacakan rute perjalanan kereta

### 🎁 Promosi
- Halaman promosi dan penawaran khusus

---

## 🛠️ Tech Stack

| Layer        | Teknologi                                      |
| ------------ | ---------------------------------------------- |
| **Backend**  | PHP 8.2+, Laravel 12                           |
| **Frontend** | Blade Templates, Tailwind CSS 3, Vite 7        |
| **Realtime** | Laravel Reverb (WebSocket)                      |
| **Auth**     | Laravel Socialite (Google OAuth), OTP via Email |
| **Reactive** | Livewire 3                                      |
| **Database** | MySQL                                           |

---

## 📁 Struktur Proyek

```
SpoorGo/
├── app/
│   └── Http/
│       ├── Controllers/       # Controller utama (Train, Ticket, Scan, TopUp, dll.)
│       │   └── Auth/          # Auth controllers (Login, Register, Google, OTP)
│       └── Middleware/         # Middleware (OperatorAccess, dll.)
├── database/
│   ├── migrations/            # 28 file migrasi database
│   └── seeders/               # Database seeders
├── resources/
│   └── views/
│       ├── auth/              # Halaman login, register, face verification, OTP
│       ├── train/             # Halaman jadwal, kursi, checkout, invoice
│       ├── wallet/            # Top-up, scan, riwayat transaksi
│       ├── operator/          # Dashboard operator & manajemen
│       ├── profile/           # Profil pengguna & membership
│       ├── chat/              # Public chat room
│       └── promotion/         # Halaman promosi
├── routes/
│   └── web.php                # Definisi seluruh route aplikasi
└── public/                    # Assets publik & entry point
```

---

## 🚀 Cara Menjalankan

### Prasyarat
- PHP ≥ 8.2
- Composer
- Node.js & NPM
- MySQL

### Instalasi

```bash
# Clone repository
git clone https://github.com/Oscurend-1205/SpoorGo-v2.1.git
cd SpoorGo-v2.1

# Install dependencies
composer install
npm install

# Konfigurasi environment
cp .env.example .env
php artisan key:generate

# Setup database (sesuaikan .env dengan kredensial database Anda)
php artisan migrate

# Build frontend assets
npm run build

# Jalankan server
php artisan serve
```

### Mode Development

```bash
# Menjalankan semua service secara bersamaan (server, queue, logs, vite)
composer dev
```

---

## 👥 Tim Pengembang

| Nama | Role |
| ---- | ---- |
| **M Auril Aditya Narendra** | Fullstack Developer & Project Manager (Ketua) |
| **Asmaratungga Avenda D P** | Front-End Developer |
| **M Adzhahabi Putra D** | System Analyst |
| **Moh Farhan Ali** | Database Engineer |
| **Yudhistira Empi** | QA Tester |
| **Audina Ike Wati** | Business Analyst (BA) |
| **Devia Amanda P** | UI/UX Designer |
| **Syani Carissa Syawaluna** | Administrator |

---

## 📄 Lisensi

Proyek ini menggunakan framework [Laravel](https://laravel.com) yang dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
