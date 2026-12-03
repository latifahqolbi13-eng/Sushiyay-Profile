<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SUSHI YAY!</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background-color: #0d0d0d; color: #ffffff; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background-color: #18181b; border: 1px solid #27272a; padding: 36px; border-radius: 14px; width: 100%; max-width: 420px; box-shadow: 0 10px 30px rgba(0,0,0,0.6); }
        .brand { text-align: center; margin-bottom: 24px; }
        .brand h1 { font-size: 24px; letter-spacing: 1.5px; }
        .brand span { color: #ef4444; }
        .brand p { color: #a1a1aa; font-size: 13px; margin-top: 6px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; color: #d4d4d8; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 14px; background-color: #27272a; border: 1px solid #3f3f46; border-radius: 8px; color: #fff; font-size: 14px; outline: none; }
        input:focus { border-color: #facc15; }
        small.err { color: #f87171; font-size: 12px; }
        button { width: 100%; padding: 12px; background-color: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        button:hover { background-color: #b91c1c; }
        .links { text-align: center; margin-top: 18px; font-size: 13px; color: #a1a1aa; }
        .links a { color: #facc15; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <h1>🍣 SUSHI <span>YAY!</span></h1>
            <p>Buat Akun Pelanggan Baru</p>
        </div>

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <small class="err">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <small class="err">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Password (min. 6 karakter)</label>
                <input type="password" name="password" required>
                @error('password') <small class="err">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="links">
            Sudah punya akun? <a href="{{ url('/login') }}">Login di sini</a>
        </div>
    </div>
</body>
</html>
