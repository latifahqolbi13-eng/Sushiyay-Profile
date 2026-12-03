@extends('admin.layout')

@section('content')
    <div class="top-bar">
        <div>
            <h2>Kelola Data Users</h2>
            <p class="subtitle" style="margin-bottom: 0;">Atur akun administrator dan pelanggan terdaftar.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-red">+ Tambah User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="font-weight: 600;">{{ $user->name }}</td>
                <td style="color: #a1a1aa;">{{ $user->email }}</td>
                <td>
                    @if($user->role === 'admin')
                        <span class="badge-pop">Admin</span>
                    @else
                        <span style="background: #27272a; color: #d4d4d8; padding: 4px 10px; border-radius: 6px; font-size: 12px;">User</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <div style="display: flex; gap: 8px; justify-content: center;">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-amber">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
