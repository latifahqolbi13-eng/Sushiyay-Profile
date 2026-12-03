@extends('layouts.master')

@section('content')
<div class="text-center mb-5 project-header">
    <h1 class="fw-black text-uppercase tracking-wider text-white">Daftar Menu Autentik <span class="text-danger-gradient">Sushi Yay!</span></h1>
    <p class="text-muted-cool fs-5 mt-2">Menampilkan seluruh variasi hidangan premium yang disajikan secara autentik.</p>
    <div class="header-line mx-auto mt-3"></div>
</div>

<!-- PAKSA LAYOUT KE SAMPING MENGGUNAKAN FLEXBOX KUSTOM -->
<div class="custom-menu-flex-row">
    @foreach($daftarMenu as $menu)
        <div class="custom-menu-flex-col">
            <div class="card card-premium position-relative overflow-hidden shadow-lg border-0 h-100 w-100">
                
                @if($menu->is_rekomendasi)
                    <div class="badge-populer">
                        <span>⭐ POPULER</span>
                    </div>
                @endif

                <!-- Container Gambar dengan Efek Zoom -->
                <div class="card-img-container">
                    <img src="{{ asset($menu->gambar_url) }}" class="card-img-top" alt="{{ $menu->nama_menu }}">
                    <div class="category-overlay">
                        <span class="badge badge-category">{{ $menu->kategori }}</span>
                    </div>
                </div>
                
                <!-- Isi Konten Card Premium -->
                <div class="card-body d-flex flex-column text-white p-4">
                    <h4 class="card-title fw-bold mb-2 text-glow">{{ $menu->nama_menu }}</h4>
                    <p class="card-text text-muted-cool small flex-grow-1 line-height-relaxed">{{ $menu->deskripsi }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top-dark">
                        <span class="text-muted-cool text-uppercase small tracking-wider style-label" style="font-size: 0.75rem;">Harga</span>
                        <span class="price-tag">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                    </div>
                </div>

            </div>
        </div>
    @endforeach
</div>

<!-- GAYA CSS KHUSUS UNTUK MEMAKSA TAMPILAN HORIZONTAL -->
<style>
    /* Mengatur kontainer utama agar berjejer ke samping */
    .custom-menu-flex-row {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        gap: 24px !important;
        justify-content: center !important;
        width: 100% !important;
    }

    /* Mengatur lebar tiap kartu (Dibagi 3 kolom pas di layar PC/Laptop) */
    .custom-menu-flex-col {
        flex: 0 0 calc(33.333% - 16px) !important;
        min-width: 290px !important; /* Mencegah kartu kekecilan di layar HP */
        display: d-flex !important;
    }

    .fw-black { font-weight: 900; }
    .tracking-wider { letter-spacing: 2px; }
    .text-muted-cool { color: #a0aec0; }
    .line-height-relaxed { line-height: 1.6; }

    .text-danger-gradient {
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: bold;
    }

    .header-line {
        width: 60px;
        height: 4px;
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
        border-radius: 2px;
    }

    .card-premium {
        background: linear-gradient(145deg, #1e1e24, #121215) !important;
        border-radius: 16px !important;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .card-premium:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255, 65, 108, 0.15) !important;
    }

    .card-img-container {
        position: relative;
        overflow: hidden;
        height: 200px;
    }

    .card-img-container img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .card-premium:hover .card-img-container img {
        transform: scale(1.08);
    }

    .category-overlay {
        position: absolute;
        bottom: 12px;
        left: 12px;
        z-index: 5;
    }

    .badge-category {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff !important;
        padding: 6px 12px !important;
        font-size: 0.75rem !important;
        letter-spacing: 1px;
    }

    .badge-populer {
        position: absolute;
        top: 15px;
        right: -30px;
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
        color: white;
        padding: 4px 35px;
        font-weight: bold;
        font-size: 0.7rem;
        transform: rotate(45deg);
        z-index: 10;
        box-shadow: 0 2px 8px rgba(0,0,0,0.4);
        letter-spacing: 1px;
    }

    .text-glow {
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    .border-top-dark {
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
    }

    .price-tag {
        font-size: 1.3rem;
        font-weight: 800;
        color: #ffc107 !important;
    }
</style>
@endsection
