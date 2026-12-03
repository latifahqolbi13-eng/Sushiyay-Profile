@extends('admin.layout')

@section('content')
    <h2>Kelola Galeri Restoran</h2>
    <p class="subtitle">Unggah dan kelola dokumentasi foto restoran & hidangan.</p>

    <div class="form-box" style="margin-bottom: 28px;">
        <h3 style="font-size: 16px; margin-bottom: 14px; color: #facc15;">+ Upload Foto Galeri</h3>
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Judul / Keterangan Foto</label>
                <input type="text" name="judul" required>
            </div>
            <div class="form-group">
                <label>Pilih Foto (JPG/PNG/WEBP, Maks 2MB)</label>
                <input type="file" name="gambar" accept="image/*" required style="color: #d4d4d8;">
            </div>
            <button type="submit" class="btn btn-red">📤 Upload Foto</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Judul & Ubah Foto</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $gal)
            <tr>
                <td><img src="{{ asset($gal->gambar) }}"></td>
                <td>
                    <form action="{{ route('admin.galleries.update', $gal->id) }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        @csrf @method('PUT')
                        <input type="text" name="judul" value="{{ $gal->judul }}" style="padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #fff;">
                        <input type="file" name="gambar" accept="image/*" style="font-size: 12px; color: #a1a1aa;">
                        <button type="submit" class="btn btn-amber">Update</button>
                    </form>
                </td>
                <td style="text-align: center;">
                    <form action="{{ route('admin.galleries.destroy', $gal->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center; color: #71717a; padding: 24px;">Belum ada foto di galeri.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
