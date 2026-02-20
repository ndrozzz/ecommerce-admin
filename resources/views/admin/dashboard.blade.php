<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Commerce</title>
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
            background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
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
            animation: fadeInDown 0.6s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h1 {
            color: #ffffff;
            font-size: 36px;
            font-weight: 700;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
        }

        .user-role {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: rgba(79, 70, 229, 0.4);
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.2);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-value {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-change {
            color: #10b981;
            font-size: 12px;
            font-weight: 500;
        }

        .stat-change.negative {
            color: #ef4444;
        }

        /* Menu Grid */
        .section-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-left: 4px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 16px 40px rgba(79, 70, 229, 0.3);
            border-color: rgba(79, 70, 229, 0.5);
        }

        .menu-icon {
            width: 56px;
            height: 56px;
            min-width: 56px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.4) 0%, rgba(124, 58, 237, 0.4) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(79, 70, 229, 0.5);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.5);
        }

        .menu-content {
            flex: 1;
        }

        .menu-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .menu-desc {
            color: rgba(255, 255, 255, 0.65);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Footer Actions */
        .footer-actions {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 28px 32px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            animation: fadeInUp 0.6s ease-out 0.3s both;
        }

        .footer-text {
            flex: 1;
        }

        .footer-title {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .footer-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .btn-logout {
            padding: 14px 32px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
        }

        .btn-logout:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
            }

            .header {
                padding: 24px;
            }

            h1 {
                font-size: 28px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .menu-card {
                padding: 24px;
            }

            .footer-actions {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div>
                    <div class="welcome">Selamat Datang Kembali</div>
                    <h1>Admin Dashboard</h1>
                </div>
                <div class="user-info">
                    <div class="avatar">A</div>
                    <div class="user-details">
                        <div class="user-name">Administrator</div>
                        <div class="user-role">Super Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">248</div>
                <div class="stat-change">↑ 12% dari bulan lalu</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pesanan Hari Ini</div>
                <div class="stat-value">34</div>
                <div class="stat-change">↑ 8% dari kemarin</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">1,429</div>
                <div class="stat-change">↑ 5% dari minggu lalu</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pendapatan Bulan Ini</div>
                <div class="stat-value">Rp 45.2M</div>
                <div class="stat-change">↑ 18% dari bulan lalu</div>
            </div>
        </div>

        <!-- Menu Section -->
        <div class="section-title">Menu Utama</div>
        <div class="menu-grid">
            <!-- Manajemen Produk -->
            <a href="{{ route('admin.products.index') }}" class="menu-card">
                <div class="menu-icon">P</div>
                <div class="menu-content">
                    <div class="menu-title">Manajemen Produk</div>
                    <div class="menu-desc">
                        Kelola katalog produk, update stok, harga, dan informasi produk lainnya
                    </div>
                </div>
            </a>

            <!-- Keamanan Sistem -->
            <a href="{{ route('admin.security.index') }}" class="menu-card">
                <div class="menu-icon">S</div>
                <div class="menu-content">
                    <div class="menu-title">Keamanan Sistem</div>
                    <div class="menu-desc">
                        Monitor aktivitas sistem, log akses, dan kelola keamanan aplikasi
                    </div>
                </div>
            </a>
        </div>

        <!-- Footer Actions -->
        <div class="footer-actions">
            <div class="footer-text">
                <div class="footer-title">Selesai bekerja?</div>
                <div class="footer-subtitle">Logout untuk menjaga keamanan akun Anda</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>