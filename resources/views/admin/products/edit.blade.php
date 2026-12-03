@extends('admin.layout')

@section('content')
    <div style="margin-bottom: 24px;">
        <h2>Edit Menu: <span style="color: #facc15;">{{ $menu->nama_menu }}</span></h2>
        <p class="subtitle">Perbarui detail hidangan, harga, atau foto menu.</p>
    </div>

    <div class="form-box">
        <form action="{{ route('admin.products.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                @error('nama_menu') <small>{{ $message }}</small> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        @foreach(['Sushi Roll', 'Nigiri', 'Donburi', 'Ramen'] as $kat)
                            <option value="{{ $kat }}" {{ $menu->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" required>
                    @error('harga') <small>{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="deskripsi" rows="4" required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset($menu->gambar_url) }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px; border: 1px solid #3f3f46;">
                </div>
                <label>Ganti Gambar Baru (Opsional, kosongkan jika tidak diubah)</label>
                <input type="file" name="gambar" accept="image/*" style="background: #27272a; padding: 10px; border-radius: 8px; width: 100%; color: #d4d4d8; border: 1px solid #3f3f46;">
                @error('gambar') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="is_rekomendasi" id="rek" value="1" {{ $menu->is_rekomendasi ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #dc2626;">
                <label for="rek" style="margin: 0; cursor: pointer;">Jadikan Menu Rekomendasi / Populer</label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-amber">✅ Update Menu</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-gray">Batal</a>
            </div>
        </form>
    </div>
@endsection
