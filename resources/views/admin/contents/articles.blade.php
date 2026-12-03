@extends('admin.layout')

@section('content')
    <h2>Kelola Artikel & Berita</h2>
    <p class="subtitle">Tambah, edit, dan hapus artikel atau promo restoran.</p>

    <div class="form-box" style="margin-bottom: 28px;">
        <h3 style="font-size: 16px; margin-bottom: 14px; color: #facc15;">+ Tambah Artikel Baru</h3>
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Judul Artikel</label>
                <input type="text" name="judul" required>
            </div>
            <div class="form-group">
                <label>Isi Artikel</label>
                <textarea name="isi" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Gambar (Opsional, JPG/PNG, Maks 2MB)</label>
                <input type="file" name="gambar" accept="image/*" style="color: #d4d4d8;">
            </div>
            <button type="submit" class="btn btn-red">💾 Simpan Artikel</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul & Isi</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $art)
            <tr>
                <td>
                    @if($art->gambar)
                        <img src="{{ asset($art->gambar) }}">
                    @else
                        <span style="color: #71717a; font-size: 12px;">Tanpa Gambar</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.articles.update', $art->id) }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 6px;">
                        @csrf @method('PUT')
                        <input type="text" name="judul" value="{{ $art->judul }}" style="padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #fff; font-weight: bold;">
                        <textarea name="isi" rows="2" style="padding: 6px 10px; background: #27272a; border: 1px solid #3f3f46; border-radius: 6px; color: #d4d4d8;">{{ $art->isi }}</textarea>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="file" name="gambar" accept="image/*" style="font-size: 12px; color: #a1a1aa;">
                            <button type="submit" class="btn btn-amber">Update</button>
                        </div>
                    </form>
                </td>
                <td style="text-align: center;">
                    <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center; color: #71717a; padding: 24px;">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
