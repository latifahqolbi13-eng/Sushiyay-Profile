@extends('admin.layout')

@section('content')
    <div style="margin-bottom: 24px;">
        <h2>Tambah Menu Sushi Baru</h2>
        <p class="subtitle">Lengkapi informasi hidangan baru untuk ditambahkan ke katalog.</p>
    </div>

    <div class="form-box">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" value="{{ old('nama_menu') }}" placeholder="Contoh: Salmon Mentai Roll" required>
                @error('nama_menu') <small>{{ $message }}</small> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="Sushi Roll">Sushi Roll</option>
                        <option value="Nigiri">Nigiri</option>
                        <option value="Donburi">Donburi</option>
                        <option value="Ramen">Ramen</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" placeholder="25000" required>
                    @error('harga') <small>{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Deskripsi Menu</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan komposisi dan cita rasa menu..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Upload Gambar Menu (JPG/PNG/WEBP, Maks 2MB)</label>
                <input type="file" name="gambar" accept="image/*" required style="background: #27272a; padding: 10px; border-radius: 8px; width: 100%; color: #d4d4d8; border: 1px solid #3f3f46;">
                @error('gambar') <small>{{ $message }}</small> @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="is_rekomendasi" id="rek" value="1" style="width: 18px; height: 18px; accent-color: #dc2626;">
                <label for="rek" style="margin: 0; cursor: pointer;">Jadikan Menu Rekomendasi / Populer</label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-red">💾 Simpan Menu</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-gray">Batal</a>
            </div>
        </form>
    </div>
@endsection
