<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Kode OTP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .otp-box {
            background: #fef3c7;
            border: 2px dashed #f59e0b;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-label {
            font-size: 14px;
            color: #92400e;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .otp-code {
            font-size: 36px;
            font-weight: 700;
            color: #ea580c;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        .otp-validity {
            font-size: 13px;
            color: #92400e;
            margin-top: 10px;
        }
        .warning {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning-title {
            font-weight: 600;
            color: #991b1b;
            margin-bottom: 5px;
        }
        .warning-text {
            font-size: 14px;
            color: #7f1d1d;
            margin: 0;
        }
        .info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-text {
            font-size: 14px;
            color: #1e40af;
            margin: 0;
        }
        .footer {
            background: #f9fafb;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer-text {
            font-size: 12px;
            color: #6b7280;
            margin: 5px 0;
        }
        .footer-link {
            color: #f97316;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 20px;
            }
            .content {
                padding: 30px 20px;
            }
            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🔐 Verifikasi Email</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo, {{ $adminName }}!
            </div>

            <div class="message">
                Anda telah melakukan permintaan untuk mengubah alamat email akun administrator Anda. 
                Untuk melanjutkan proses perubahan email, silakan gunakan kode OTP berikut:
            </div>

            <!-- OTP Box -->
            <div class="otp-box">
                <div class="otp-label">Kode OTP Anda</div>
                <div class="otp-code">{{ $otpCode }}</div>
                <div class="otp-validity">⏱️ Berlaku selama 10 menit</div>
            </div>

            <!-- Warning -->
            <div class="warning">
                <div class="warning-title">⚠️ Penting!</div>
                <p class="warning-text">
                    Jangan bagikan kode OTP ini kepada siapapun, termasuk staff kami. 
                    Kode ini bersifat rahasia dan hanya untuk Anda.
                </p>
            </div>

            <!-- Info -->
            <div class="info">
                <p class="info-text">
                    💡 Jika Anda tidak melakukan permintaan perubahan email ini, 
                    abaikan email ini dan segera hubungi administrator sistem.
                </p>
            </div>

            <div class="message" style="margin-top: 30px;">
                Terima kasih,<br>
                <strong>Tim SMK Tunas Media</strong>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">
                Email ini dikirim secara otomatis oleh sistem.
            </p>
            <p class="footer-text">
                © {{ date('Y') }} SMK Tunas Media. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
