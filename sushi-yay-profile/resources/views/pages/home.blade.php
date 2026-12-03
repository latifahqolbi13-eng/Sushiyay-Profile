@extends('layouts.master')

@section('content')
<!-- Jumbotron Utama dengan Gambar Latar Belakang Kustom Mandiri -->
<div class="hero-container-premium">
    <div class="hero-content-inner">
        
        <!-- Tagline Atas -->
        <span class="custom-badge-red">
            🇯🇵 Authentic Japanese Taste
        </span>
        
        <!-- Judul Utama -->
        <h1 class="hero-title-premium">
            Selamat Datang di <span class="text-gold-gradient">Sushi Yay!</span>
        </h1>
        
        <!-- Sub-deskripsi Halaman -->
        <p class="hero-subtitle-premium">
            Nikmati kelezatan berbagai hidangan sushi premium dengan cita rasa otentik khas Jepang, diracik dengan bahan segar pilihan namun tetap hadir dengan <span class="highlight-danger">harga merakyat!</span>
        </p>
        
        <!-- Barisan Tombol Kontras yang Lebarnya Dibatasi Manual -->
        <div class="custom-btn-group">
            <a class="custom-btn btn-gold-solid" href="{{ route('catalog') }}">
                🍣 Lihat Menu Kami
            </a>
            <a class="custom-btn btn-white-outline" href="{{ route('about') }}">
                ℹ️ Tentang Kami
            </a>
        </div>
        
    </div>
</div>

<!-- Gaya CSS Kustom Mandiri untuk Mengatasi Eror Bootstrap -->
<style>
    /* Kontainer Utama - Memanggil Gambar Sushi Lokal Milik Anda */
    .hero-container-premium {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), 
                    url("{{ asset('images/sushi_roll.jpg') }}") no-repeat center center;
        background-size: cover;
        min-height: 55vh;
        border-radius: 16px;
        border: 1px solid #2a2a2a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .hero-content-inner {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }

    /* Badge Merah */
    .custom-badge-red {
        display: inline-block;
        background-color: #dc3545;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 6px 16px;
        border-radius: 50px;
        margin-bottom: 20px;
    }

    /* Tipografi Judul & Subtitle */
    .hero-title-premium {
        font-size: 2.8rem;
        font-weight: 900;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 15px;
        letter-spacing: -1px;
    }

    .text-gold-gradient {
        color: #ffc107;
        text-shadow: 0 0 10px rgba(255, 193, 7, 0.2);
    }

    .hero-subtitle-premium {
        font-size: 1.1rem;
        color: #dddddd;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .highlight-danger {
        color: #ff4d4d;
        font-weight: bold;
    }

    /* Barisan Tombol Mandiri - Membatasi Lebar Tombol Agar Tidak Melar */
    .custom-btn-group {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .custom-btn {
        display: inline-block;
        padding: 12px 30px;
        font-size: 1rem;
        font-weight: bold;
        text-decoration: none;
        border-radius: 50px;
        transition: all 0.3s ease;
        min-width: 220px; /* Batasan lebar tombol agar pas di layar */
        text-align: center;
    }

    .btn-gold-solid {
        background-color: #ffc107;
        color: #121212;
    }

    .btn-gold-solid:hover {
        background-color: #e0a800;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(255, 193, 7, 0.4);
    }

    .btn-white-outline {
        background-color: transparent;
        color: #ffffff;
        border: 2px solid #ffffff;
    }

    .btn-white-outline:hover {
        background-color: #ffffff;
        color: #121212;
        transform: translateY(-3px);
    }
</style>
@endsection
