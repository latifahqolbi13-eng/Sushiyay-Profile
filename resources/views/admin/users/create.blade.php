@extends('admin.layout')

@section('content')
    <h2>Tambah User Baru</h2>
    <p class="subtitle">Buat akun admin atau pelanggan baru.</p>

    <div class="form-box">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Password (min. 6 karakter)</label>
                <input type="password" name="password" required>
                @error('password') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Role Akun</label>
                <select name="role">
                    <option value="user">User (Pelanggan)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" class="btn btn-red">💾 Simpan User</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Batal</a>
            </div>
        </form>
    </div>
@endsection
