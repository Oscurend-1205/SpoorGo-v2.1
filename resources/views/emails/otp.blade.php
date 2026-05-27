<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password SpoorGo</title>
    <style>
        /* Standar reset untuk email */
        body { margin: 0; padding: 0; background-color: #f3f4f6; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f3f4f6; padding-bottom: 40px; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 500px; border-radius: 16px; overflow: hidden; margin-top: 40px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        /* SpoorGo Branding */
        .header { background-color: #153e7e; padding: 30px; text-align: center; }
        .content { padding: 40px 30px; text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        h1 { color: #ffffff; margin: 0; font-size: 28px; letter-spacing: 1px; }
        h2 { color: #1f2937; margin-bottom: 10px; font-size: 22px; }
        p { color: #4b5563; line-height: 1.6; font-size: 15px; }

        /* OTP Box */
        .otp-container { 
            background-color: #f9fafb; 
            border: 2px dashed #d1d5db; 
            padding: 20px; 
            margin: 25px 0; 
            border-radius: 12px;
        }
        .otp-code { 
            font-family: 'Courier New', Courier, monospace;
            font-size: 36px; 
            font-weight: bold; 
            color: #ea580c; /* SpoorGo Orange */
            letter-spacing: 8px; 
        }

        /* Footer */
        .footer { padding: 20px; text-align: center; font-family: sans-serif; }
        .footer p { color: #9ca3af; font-size: 12px; }
        
        .btn-note { font-size: 13px; color: #6b7280; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main">
            <div class="header">
                <h1>SPOORGO!</h1>
            </div>

            <div class="content">
                <h2>Verifikasi Kode OTP</h2>
                <p>Halo,</p>
                <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun SpoorGo Anda. Gunakan kode OTP di bawah ini untuk melanjutkan:</p>

                <div class="otp-container">
                    <div class="otp-code">{{ $otp }}</div>
                </div>

                <p class="btn-note">Kode ini berlaku selama <strong>10 menit</strong>.</p>
                <p style="margin-top: 25px;">Jika Anda tidak merasa melakukan permintaan ini, silakan abaikan email ini dengan aman.</p>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2026 SpoorGo Team. Semua Hak Dilindungi.<br>
            Perjalanan Kereta Lebih Mudah.</p>
        </div>
    </div>
</body>
</html>