@extends('admin.layout')

@section('content')
    <h2>Kelola Profil Perusahaan</h2>
    <p class="subtitle">Atur informasi identitas dan kontak perusahaan Sushi Yay!.</p>

    <div class="form-box" style="margin-bottom: 28px;">
        <h3 style="font-size: 16px; margin-bottom: 14px; color: #facc15;">+ Tambah Data Profil</h3>
        <form action="{{ route('admin.profiles.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Perusahaan / Cabang</label>
                <input type="text" name="nama_perusahaan" placeholder="PT Sushi Yay Indonesia" required>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" required></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" required>
                </div>
                <div class="form-group">
                    <label>Kontak / Telepon</label>
                    <input type="text" name="kontak" required>
                </div>
            </div>
            <button type="submit" class="btn btn-red">💾 Simpan Profil</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Detail Profil Perusahaan</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($profiles as $prof)
            <tr>
                <td>
                    <form action="{{ route('admin.profiles.update', $prof->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 8px;">
                        @csrf @method('PUT')
                        <input type="text" name="nama_perusahaan" value="{{ $prof->nama_perusahaan }}" style="padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #fff; font-weight: bold;">
                        <textarea name="deskripsi" rows="2" style="padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #d4d4d8;">{{ $prof->deskripsi }}</textarea>
                        <div style="display: flex; gap: 8px;">
                            <input type="text" name="alamat" value="{{ $prof->alamat }}" style="flex: 1; padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #d4d4d8;">
                            <input type="text" name="kontak" value="{{ $prof->kontak }}" style="width: 200px; padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #d4d4d8;">
                            <button type="submit" class="btn btn-amber">Update</button>
                        </div>
                    </form>
                </td>
                <td style="text-align: center;">
                    <form action="{{ route('admin.profiles.destroy', $prof->id) }}" method="POST" onsubmit="return confirm('Hapus profil ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="2" style="text-align: center; color: #71717a; padding: 24px;">Belum ada data profil perusahaan.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
