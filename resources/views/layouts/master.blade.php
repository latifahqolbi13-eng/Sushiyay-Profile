<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sushi Yay! - Premium Company Profile</title>
    
    <!-- Memanggil Aset Bootstrap Lokal Wajib Menggunakan Fungsi Asset -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    
    <style>
        body { background-color: #121212; color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background-color: #1a1a1a !important; border-bottom: 3px solid #dc3545; }
        .navbar-brand, .nav-link { color: #ffffff !important; }
        .nav-link.active { color: #ffc107 !important; font-weight: bold; }
        .text-gold { color: #ffc107; }
        footer { background-color: #1a1a1a; border-top: 1px solid #2a2a2a; padding: 20px 0; margin-top: 50px; }

        /* --- UTILITY & TYPOGRAPHY ENHANCEMENT --- */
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

        /* --- PREMIUM CARD DESIGN (LAYOUT KE SAMPING) --- */
        .card-premium {
            background: linear-gradient(145deg, #1e1e24, #121215) !important;
            border-radius: 16px !important;
            color: #ffffff !important;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .card-premium .card-title, .card-premium h5 {
            color: #ffffff !important;
        }

        /* Efek Hover Mengangkat & Glow */
        .card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(255, 65, 108, 0.15) !important;
        }

        /* Container Gambar & Efek Zoom saat Hover */
        .card-img-container {
            position: relative;
            overflow: hidden;
            height: 220px;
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

        /* Kategori Transparan di Atas Gambar */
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
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Label Populer Modern Ribbon */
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

        /* Text & Harga Style */
        .text-glow {
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .border-top-dark {
            border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        .price-tag {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(45deg, #ffc107, #ff9800);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>

    <!-- Navigasi Utama -->
    <nav class="navbar navbar-expand navbar-dark sticky-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center py-2">
            <a class="navbar-brand fw-bold text-uppercase mb-2 mb-md-0" href="{{ route('home') }}">
                🍣 Sushi <span class="text-danger">Yay!</span>
            </a>
            <div class="d-block">
                <ul class="navbar-nav d-flex flex-row gap-2 gap-md-4">
                    <li class="nav-item"><a class="nav-link px-2 {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-2 {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-2 {{ Route::is('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">Product</a></li>
                    <li class="nav-item"><a class="nav-link px-2 {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link px-2 {{ Route::is('developer') ? 'active' : '' }}" href="{{ route('developer') }}">Developer Profile</a></li>

                    <!-- Tombol Dinamis Login / Dashboard / Logout (Seragam) -->
                    @if(session()->has('user_id'))
                        @if(session('role') === 'admin')
                            <li class="nav-item"><a class="nav-link px-2" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link px-2" href="{{ url('/logout') }}">Logout ({{ session('user_name') }})</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link px-2 {{ Route::is('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Tempat Menampung Konten Halaman Berubah-ubah -->
    <div class="container my-5" style="min-height: 75vh;">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="text-center text-muted">
        <p class="mb-0">&copy; 2026 Sushi Yay! International. Tugas Praktikum Rekayasa Web.</p>
    </footer>

    <!-- Memanggil JS Bootstrap Lokal -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
