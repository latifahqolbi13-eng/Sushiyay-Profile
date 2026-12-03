@extends('admin.layout')

@section('content')
    <div style="margin-bottom: 28px;">
        <h2>Dashboard Administrator</h2>
        <p class="subtitle">Selamat datang kembali, <strong style="color: #facc15;">{{ session('user_name') }}</strong>! Kelola menu dan operasional Sushi Yay! dari sini.</p>
    </div>

    <!-- 3 Kartu Statistik Sejajar -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 32px;">
        <div style="background: linear-gradient(145deg, #1e1e24, #141417); border: 1px solid #27272a; border-left: 4px solid #facc15; padding: 24px; border-radius: 12px;">
            <p style="color: #a1a1aa; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">🍱 Total Menu Sushi</p>
            <h3 style="font-size: 36px; font-weight: 800; color: #facc15; margin-top: 10px;">{{ $totalMenu }}</h3>
            <p style="color: #71717a; font-size: 12px; margin-top: 6px;">Item tersedia di katalog</p>
        </div>

        <div style="background: linear-gradient(145deg, #1e1e24, #141417); border: 1px solid #27272a; border-left: 4px solid #ef4444; padding: 24px; border-radius: 12px;">
            <p style="color: #a1a1aa; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">🔥 Menu Rekomendasi</p>
            <h3 style="font-size: 36px; font-weight: 800; color: #ef4444; margin-top: 10px;">{{ $menuRekomendasi }}</h3>
            <p style="color: #71717a; font-size: 12px; margin-top: 6px;">Menu andalan berlabel Populer</p>
        </div>

        <div style="background: linear-gradient(145deg, #1e1e24, #141417); border: 1px solid #27272a; border-left: 4px solid #10b981; padding: 24px; border-radius: 12px;">
            <p style="color: #a1a1aa; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">👥 Pengguna Terdaftar</p>
            <h3 style="font-size: 36px; font-weight: 800; color: #10b981; margin-top: 10px;">{{ $totalUser }}</h3>
            <p style="color: #71717a; font-size: 12px; margin-top: 6px;">Akun admin & pelanggan</p>
        </div>
    </div>

    <!-- Panel Akses Cepat -->
    <div style="background: #18181b; border: 1px solid #27272a; padding: 24px; border-radius: 12px;">
        <h3 style="font-size: 16px; margin-bottom: 12px; color: #f4f4f5;">⚡ Aksi Cepat Administrator</h3>
        <p style="color: #a1a1aa; font-size: 13px; margin-bottom: 16px;">Gunakan tombol di bawah untuk langsung mengelola data katalog Sushi Yay!:</p>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ url('/admin/products') }}" class="btn btn-red">🍱 Kelola Daftar Menu</a>
            <a href="{{ url('/admin/products/create') }}" class="btn btn-amber">+ Tambah Menu Baru</a>
            <a href="{{ url('/catalog') }}" target="_blank" class="btn btn-gray">🌐 Cek Tampilan Katalog</a>
        </div>
    </div>
@endsection
