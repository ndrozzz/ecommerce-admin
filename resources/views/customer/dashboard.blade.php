<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Dashboard</title>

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
    background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 70%);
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

/* HEADER */
.header {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 32px 40px;
    border-radius: 16px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    border-left: 4px solid #3b82f6;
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
    background: linear-gradient(135deg, rgba(59,130,246,0.4), rgba(37,99,235,0.4));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
    color: white;
}

h1 {
    color: white;
    font-size: 32px;
}

.header-desc {
    color: rgba(255,255,255,0.7);
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
    gap: 24px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4);
    transition: .3s;
    text-decoration: none;
    color: white;
}

.card:hover {
    transform: translateY(-6px);
    background: rgba(255,255,255,0.15);
}

.card-icon {
    width: 52px;
    height: 52px;
    background: linear-gradient(135deg, rgba(59,130,246,0.3), rgba(37,99,235,0.3));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 16px;
}

.card-title {
    font-size: 20px;
    margin-bottom: 8px;
}

.card-desc {
    font-size: 14px;
    color: rgba(255,255,255,0.7);
}

/* STAT */
.stat {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 6px;
}

/* LOGOUT */
.logout {
    margin-top: 30px;
    text-align: right;
}

.logout button {
    background: rgba(239,68,68,0.2);
    border: 1px solid rgba(239,68,68,0.5);
    color: #ef4444;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
}

.logout button:hover {
    background: rgba(239,68,68,0.35);
}
</style>
</head>

<body>
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="header-top">
            <div class="header-icon">C</div>
            <h1>Customer Dashboard</h1>
        </div>
        <p class="header-desc">
            Selamat datang, {{ auth()->user()->name }}.  
            Temukan dan lihat produk terbaik kami.
        </p>
    </div>

    <!-- GRID MENU -->
    <div class="grid">

        <!-- STAT PRODUK -->
        <div class="card">
            <div class="card-icon">📦</div>
            <div class="stat">{{ $products->count() }}</div>
            <div class="card-desc">Produk tersedia</div>
        </div>

        <!-- STATUS AKUN -->
        <div class="card">
            <div class="card-icon">👤</div>
            <div class="stat">Aktif</div>
            <div class="card-desc">Status akun customer</div>
        </div>

        <!-- LIHAT PRODUK -->
        <a href="{{ route('customer.products.index') }}" class="card">
            <div class="card-icon">🛒</div>
            <div class="card-title">Lihat Produk</div>
            <div class="card-desc">
                Jelajahi semua produk yang tersedia
            </div>
        </a>

    </div>

    <!-- LOGOUT -->
    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</div>
</body>
</html>
