<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Menu SUSHI YAY!</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #dc2626; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #dc2626; }
        .header p { margin: 4px 0 0; color: #555; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background-color: #18181b; color: #ffffff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DAFTAR MENU SUSHI YAY!</h2>
        <p>Dicetak oleh Administrator pada: {{ date('d M Y, H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $index => $menu)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $menu->nama_menu }}</strong></td>
                <td>{{ $menu->kategori }}</td>
                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>{{ $menu->is_rekomendasi ? 'Populer' : 'Reguler' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
