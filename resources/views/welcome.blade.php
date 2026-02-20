<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Management System</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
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
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            display: flex;
            gap: 30px;
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            z-index: 1;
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
        
        .box {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .box:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 16px 40px rgba(79, 70, 229, 0.3), 0 8px 16px rgba(0, 0, 0, 0.5);
            border-color: rgba(79, 70, 229, 0.3);
        }
        
        .info { 
            text-align: center; 
            border-left: 4px solid rgba(79, 70, 229, 0.8);
            position: relative;
            overflow: hidden;
        }
        
        .info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(99, 102, 241, 0.05) 100%);
            pointer-events: none;
            border-radius: 16px;
        }
        
        .icon-box {
            width: 70px; 
            height: 70px;
            background: rgba(79, 70, 229, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(79, 70, 229, 0.3);
            border-radius: 16px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        h2 { 
            font-size: 26px; 
            color: #ffffff; 
            margin-bottom: 12px; 
            font-weight: 600;
        }
        
        p { 
            color: rgba(255, 255, 255, 0.8); 
            line-height: 1.7; 
            font-size: 15px; 
        }
        
        .subtitle { 
            margin-top: 20px; 
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }
        
        a.btn {
            display: block;
            margin-top: 20px;
            padding: 16px 28px;
            background: linear-gradient(135deg, #4f46e5 0%, #5b51e8 100%);
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 10px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        a.btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        a.btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        a.btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }
        
        a.btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        }
        
        .divider {
            margin: 28px 0;
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }
        
        .badge {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(79, 70, 229, 0.3);
            color: #ffffff;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            margin-top: 18px;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);
            border: 1px solid rgba(79, 70, 229, 0.5);
        }
        
        @media (max-width: 768px) {
            .container { 
                flex-direction: column; 
                gap: 20px;
            }
            
            .box {
                padding: 32px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .icon-box {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- INFO SISTEM -->
    <div class="box info">
        <div class="icon-box">🛍️</div>
        <h2>E-Commerce Management</h2>
        <p>
            Sistem Manajemen E-Commerce<br>
            Admin Panel & Customer Dashboard
        </p>
        <span class="badge">✓ Sistem Aktif</span>
        <p class="subtitle">
            Silakan login atau daftar untuk melanjutkan
        </p>
    </div>
    
    <!-- LOGIN & REGISTER -->
    <div class="box">
        <h2>Akses Sistem</h2>
        <p>Silakan login untuk melanjutkan:</p>
        <a href="{{ route('login') }}" class="btn">
            Login
        </a>
        <div class="divider"></div>
        <p style="font-size: 14px; text-align: center; color: rgba(255, 255, 255, 0.6);">
            Belum punya akun? <a href="{{ route('register') }}" style="color: #818cf8; text-decoration: none; font-weight: 500; transition: color 0.3s;" onmouseover="this.style.color='#6366f1'" onmouseout="this.style.color='#818cf8'">Registrasi gratis</a>
        </p>
    </div>
</div>
</body>
</html>