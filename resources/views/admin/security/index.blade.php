<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keamanan Sistem - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1f2937 0%, #111827 50%, #000000 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.08) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease-out;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateX(-4px);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 32px 40px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            border-left: 4px solid #ef4444;
            animation: slideInRight 0.6s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .header-top {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.4) 0%, rgba(220, 38, 38, 0.4) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(239, 68, 68, 0.5);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        h1 {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
        }

        .header-desc {
            color: rgba(255, 255, 255, 0.7);
            font-size: 15px;
            line-height: 1.6;
        }

        /* Security Grid */
        .security-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .security-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: block;
            animation: fadeInUp 0.6s ease-out both;
        }

        .security-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .security-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .security-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .security-card:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.15);
        }

        .security-card.clickable:hover {
            border-color: rgba(79, 70, 229, 0.5);
            box-shadow: 0 16px 40px rgba(79, 70, 229, 0.25);
        }

        .security-card.password-card:hover {
            border-color: rgba(239, 68, 68, 0.5);
            box-shadow: 0 16px 40px rgba(239, 68, 68, 0.25);
        }

        .security-card.log-card:hover {
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 16px 40px rgba(59, 130, 246, 0.25);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.3) 0%, rgba(124, 58, 237, 0.3) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(79, 70, 229, 0.4);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
        }

        .password-card .card-icon {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.3) 0%, rgba(220, 38, 38, 0.3) 100%);
            border-color: rgba(239, 68, 68, 0.4);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .log-card .card-icon {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.3) 0%, rgba(37, 99, 235, 0.3) 100%);
            border-color: rgba(59, 130, 246, 0.4);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .security-card:hover .card-icon {
            transform: scale(1.1);
        }

        .status-badge {
            padding: 6px 12px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.4);
            border-radius: 20px;
            font-size: 12px;
            color: #10b981;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .card-desc {
            color: rgba(255, 255, 255, 0.65);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .card-footer {
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .feature-item {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .feature-item::before {
            content: '✓';
            color: #10b981;
            font-weight: bold;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
            }

            .header {
                padding: 24px;
            }

            h1 {
                font-size: 26px;
            }

            .security-grid {
                grid-template-columns: 1fr;
            }

            .security-card {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Back Button -->
        <a href="{{ route('dashboard') }}" class="back-btn">
            ← Kembali ke Dashboard
        </a>

        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="header-icon">S</div>
                <h1>Keamanan Sistem</h1>
            </div>
            <p class="header-desc">
                Kelola dan pantau seluruh aspek keamanan sistem. Pastikan akses terlindungi dan aktivitas terpantau dengan baik.
            </p>
        </div>

        <!-- Security Grid -->
        <div class="security-grid">
            <!-- Password Card -->
            <a href="{{ route('admin.security.password') }}" class="security-card password-card clickable">
                <div class="card-header">
                    <div class="card-icon">P</div>
                </div>
                <div class="card-title">Ganti Password Admin</div>
                <div class="card-desc">
                    Update password akun administrator untuk menjaga keamanan akses sistem
                </div>
                <div class="card-footer">
                    <div class="feature-list">
                        <div class="feature-item">Validasi password kuat</div>
                        <div class="feature-item">Enkripsi tingkat tinggi</div>
                        <div class="feature-item">Notifikasi perubahan</div>
                    </div>
                </div>
            </a>

            <!-- Log Activity Card -->
            <a href="{{ route('admin.security.log') }}" class="security-card log-card clickable">
                <div class="card-header">
                    <div class="card-icon">L</div>
                </div>
                <div class="card-title">Log Aktivitas Sistem</div>
                <div class="card-desc">
                    Pantau semua aktivitas dan akses yang terjadi dalam sistem secara real-time
                </div>
                <div class="card-footer">
                    <div class="feature-list">
                        <div class="feature-item">Tracking aktivitas user</div>
                        <div class="feature-item">Log login & logout</div>
                        <div class="feature-item">Riwayat perubahan data</div>
                    </div>
                </div>
            </a>

            <!-- Protection Info Card -->
            <div class="security-card">
                <div class="card-header">
                    <div class="card-icon">P</div>
                    <span class="status-badge">Aktif</span>
                </div>
                <div class="card-title">Proteksi Akses</div>
                <div class="card-desc">
                    Sistem proteksi otomatis yang berjalan untuk melindungi aplikasi Anda
                </div>
                <div class="card-footer">
                    <div class="feature-list">
                        <div class="feature-item">Role-based access control</div>
                        <div class="feature-item">Session validation aktif</div>
                        <div class="feature-item">CSRF protection enabled</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>