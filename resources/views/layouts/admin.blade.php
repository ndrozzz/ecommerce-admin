<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f172a, #020617);
            color: white;
            min-height: 100vh;
        }

        header {
            background: rgba(0,0,0,0.4);
            padding: 16px 30px;
            font-size: 20px;
            font-weight: bold;
        }

        main {
            padding: 40px;
        }
    </style>
</head>
<body>

<header>
    🛠️ Admin Panel
</header>

<main>
    {{-- INI YANG PENTING --}}
    @yield('content')
</main>

</body>
</html>
