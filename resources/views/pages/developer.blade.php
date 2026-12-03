@extends('layouts.master')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold text-uppercase tracking-wider">Developer Profile</h1>
    <p class="text-muted fs-5 mt-2">Profil pengembang aplikasi web Company Profile Sushi Yay!</p>
    <div class="header-line mx-auto mt-3"></div>
</div>

<div class="card card-premium p-4 p-md-5 shadow-lg border-0 text-center mx-auto" style="max-width: 750px;">
    <!-- Avatar / Foto Profil -->
    <div class="profile-avatar-container mx-auto mb-4">
        <div class="profile-avatar bg-danger d-flex align-items-center justify-content-center shadow">
            <span class="fs-1">🎓</span>
        </div>
    </div>

    <!-- Data Utama (Nama & NIM) -->
    <h2 class="fw-bold text-white text-glow mb-1">Latifah Qolbi Rahmanih</h2>
    <h5 class="text-warning fw-bold mb-4 tracking-wide">NIM: 251011700521</h5>
    
    <div class="separator-dark my-4"></div>

    <!-- Detail Informasi Akademik -->
    <div class="row text-start justify-content-center px-md-4">
        <div class="col-12 mb-3 d-flex align-items-center info-row p-3 rounded">
            <div class="info-icon bg-secondary-dark text-center me-3">🏫</div>
            <div>
                <small class="text-muted-cool text-uppercase d-block tracking-wider" style="font-size: 0.75rem;">Instansi / Kampus</small>
                <span class="text-white fw-semibold fs-5">Universitas Pamulang</span>
            </div>
        </div>
        
        <div class="col-md-6 mb-3 mb-md-0 d-flex align-items-center info-row p-3 rounded">
            <div class="info-icon bg-secondary-dark text-center me-3">📚</div>
            <div>
                <small class="text-muted-cool text-uppercase d-block tracking-wider" style="font-size: 0.75rem;">Program Studi</small>
                <span class="text-white fw-semibold fs-6">Sistem Informasi</span>
            </div>
        </div>

        <div class="col-md-6 d-flex align-items-center info-row p-3 rounded">
            <div class="info-icon bg-secondary-dark text-center me-3">🚪</div>
            <div>
                <small class="text-muted-cool text-uppercase d-block tracking-wider" style="font-size: 0.75rem;">Kelas</small>
                <span class="text-white fw-semibold fs-6">03SIFE004</span>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS Tambahan khusus Halaman Profil agar Tampilan Sangat Estetik -->
<style>
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #2a2a2a;
    }
    .profile-avatar-container {
        width: 120px;
    }
    .separator-dark {
        height: 1px;
        background-color: rgba(255, 255, 255, 0.08);
    }
    .info-row {
        background-color: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transition: 0.3s;
    }
    .info-row:hover {
        background-color: rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 193, 7, 0.2);
    }
    .info-icon {
        width: 45px;
        height: 45px;
        line-height: 45px;
        background-color: rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        font-size: 1.25rem;
    }
</style>
@endsection

