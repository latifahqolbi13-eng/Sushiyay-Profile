<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SUSHI YAY!</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: #0d0d0d; color: #ffffff; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background-color: #18181b; border: 1px solid #27272a; padding: 36px; border-radius: 14px; width: 100%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.6); }
        .brand { text-align: center; margin-bottom: 24px; }
        .brand h1 { font-size: 24px; letter-spacing: 1.5px; }
        .brand span { color: #ef4444; }
        .brand p { color: #a1a1aa; font-size: 13px; margin-top: 6px; }
        .alert-error { background: rgba(239,68,68,0.15); border: 1px solid #ef4444; color: #fca5a5; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: rgba(34,197,94,0.15); border: 1px solid #22c55e; color: #86efac; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: #d4d4d8; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 14px; background-color: #27272a; border: 1px solid #3f3f46; border-radius: 8px; color: #fff; font-size: 14px; outline: none; }
        input:focus { border-color: #facc15; }
        small.err { color: #f87171; font-size: 12px; }
        button { width: 100%; padding: 12px; background-color: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 6px; transition: 0.2s; }
        button:hover { background-color: #b91c1c; }
        .links { text-align: center; margin-top: 18px; font-size: 13px; color: #a1a1aa; }
        .links a { color: #facc15; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .back { display: block; margin-top: 12px; color: #71717a !important; font-size: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h1>🍣 SUSHI <span>YAY!</span></h1>
            <p>Masuk ke Akun Administrator / Pelanggan</p>
        </div>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@sushiyay.com" required>
                @error('email') <small class="err">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
                @error('password') <small class="err">{{ $message }}</small> @enderror
            </div>

            <button type="submit">Masuk Sekarang</button>
        </form>

        <div class="links">
            Belum punya akun? <a href="{{ url('/register') }}">Daftar di sini</a>
            <a href="{{ url('/') }}" class="back">&larr; Kembali ke Website Utama</a>
        </div>
    </div>
</body>
</html>
