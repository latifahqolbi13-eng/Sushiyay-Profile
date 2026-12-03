@extends('admin.layout')

@section('content')
    <h2>Edit User: <span style="color: #facc15;">{{ $user->name }}</span></h2>
    <p class="subtitle">Perbarui informasi atau hak akses pengguna.</p>

    <div class="form-box">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Password Baru (Kosongkan jika tidak ingin mengganti)</label>
                <input type="password" name="password">
                @error('password') <small>{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Role Akun</label>
                <select name="role">
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User (Pelanggan)</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 20px;">
                <button type="submit" class="btn btn-amber">✅ Update User</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Batal</a>
            </div>
        </form>
    </div>
@endsection
