<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SUSHI YAY!</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: #09090b; color: #ffffff; display: flex; min-height: 100vh; }
        aside { width: 250px; background-color: #18181b; border-right: 1px solid #27272a; padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between; position: relative; z-index: 10; }
        .logo { font-size: 20px; font-weight: bold; letter-spacing: 1px; margin-bottom: 30px; padding-left: 10px; }
        .logo span { color: #ef4444; }
        nav a { display: block; padding: 12px 14px; border-radius: 8px; text-decoration: none; color: #d4d4d8; font-size: 14px; margin-bottom: 8px; cursor: pointer; }
        nav a:hover { background-color: #27272a; color: #fff; }
        nav a.active { background-color: #dc2626; color: #fff; font-weight: 600; }
        nav a.web-link { color: #facc15; margin-top: 14px; border: 1px solid #3f3f46; }
        .btn-logout { width: 100%; padding: 10px; background-color: #27272a; color: #d4d4d8; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; }
        .btn-logout:hover { background-color: #dc2626; color: #fff; }
        main { flex: 1; padding: 32px; overflow-x: auto; }
        .alert-success { background: rgba(34,197,94,0.15); border: 1px solid #22c55e; color: #86efac; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        h2 { font-size: 24px; margin-bottom: 6px; }
        .subtitle { color: #a1a1aa; font-size: 14px; margin-bottom: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .stat-card { background: #18181b; border: 1px solid #27272a; padding: 24px; border-radius: 12px; }
        .stat-card p { color: #a1a1aa; font-size: 13px; }
        .stat-card h3 { font-size: 32px; margin-top: 8px; color: #facc15; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; border: none; cursor: pointer; }
        .btn-red { background: #dc2626; color: #fff; }
        .btn-red:hover { background: #b91c1c; }
        .btn-amber { background: #f59e0b; color: #000; }
        .btn-gray { background: #3f3f46; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #18181b; border-radius: 12px; overflow: hidden; }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #27272a; font-size: 14px; }
        th { background: #27272a; color: #d4d4d8; font-size: 12px; text-transform: uppercase; }
        td img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; background: #27272a; }
        .badge-pop { background: rgba(239,68,68,0.2); color: #f87171; padding: 4px 10px; border-radius: 6px; font-size: 12px; }
        .form-box { background: #18181b; border: 1px solid #27272a; padding: 24px; border-radius: 12px; max-width: 600px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; color: #d4d4d8; margin-bottom: 6px; }
        .form-group input[type="text"], .form-group input[type="number"], .form-group input[type="email"], .form-group input[type="password"], .form-group select, .form-group textarea {
            width: 100%; padding: 10px 12px; background: #27272a; border: 1px solid #3f3f46; border-radius: 8px; color: #fff; font-size: 14px;
        }
        small { color: #f87171; font-size: 12px; }
    </style>
</head>
<body>
    <aside>
        <div>
            <div class="logo">🍣 SUSHI <span>YAY!</span></div>
            <nav>
                <a href="{{ url('/admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                <a href="{{ url('/admin/products') }}" class="{{ request()->is('admin/products*') ? 'active' : '' }}">🍱 Kelola Menu (Product)</a>
                <a href="{{ url('/admin/users') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">👥 Kelola Users</a>
                <a href="{{ url('/admin/articles') }}" class="{{ request()->is('admin/articles*') ? 'active' : '' }}">📰 Kelola Artikel</a>
                <a href="{{ url('/admin/profiles') }}" class="{{ request()->is('admin/profiles*') ? 'active' : '' }}">🏢 Profil Perusahaan</a>
                <a href="{{ url('/admin/galleries') }}" class="{{ request()->is('admin/galleries*') ? 'active' : '' }}">🖼️ Kelola Galeri</a>
                <a href="{{ url('/catalog') }}" target="_blank" class="web-link">🌐 Lihat Website Utama</a>
            </nav>
        </div>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout ({{ session('user_name') }})</button>
        </form>
    </aside>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
