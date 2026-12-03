@extends('admin.layout')

@section('content')
    <div class="top-bar">
        <div>
            <h2>Kelola Menu Sushi</h2>
            <p class="subtitle" style="margin-bottom: 0;">Tambah, ubah, hapus menu, dan cetak laporan PDF.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.products.pdf') }}" class="btn btn-amber">📄 Export PDF</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-red">+ Tambah Menu</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
            <tr>
                <td>
                    <img src="{{ asset($menu->gambar_url) }}" alt="{{ $menu->nama_menu }}">
                </td>
                <td style="font-weight: 600;">{{ $menu->nama_menu }}</td>
                <td style="color: #a1a1aa;">{{ $menu->kategori }}</td>
                <td style="color: #facc15; font-weight: bold;">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>
                    @if($menu->is_rekomendasi)
                        <span class="badge-pop">Populer</span>
                    @else
                        <span style="color: #71717a; font-size: 12px;">Reguler</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <div style="display: flex; gap: 8px; justify-content: center;">
                        <a href="{{ route('admin.products.edit', $menu->id) }}" class="btn btn-amber">Edit</a>
                        <form action="{{ route('admin.products.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-red">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #71717a; padding: 30px;">Belum ada data menu sushi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection
