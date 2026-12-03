<?php

namespace App\Http\Controllers;

use App\Models\SushiMenu;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminProductController extends Controller
{
    // 1. Halaman Dashboard Admin
    public function dashboard()
    {
        $totalMenu = SushiMenu::count();
        $totalUser = User::count();
        $menuRekomendasi = SushiMenu::where('is_rekomendasi', true)->count();

        return view('admin.dashboard', compact('totalMenu', 'totalUser', 'menuRekomendasi'));
    }

    // 2. Read: Tampilkan Semua Menu
    public function index()
    {
        $menus = SushiMenu::latest()->get();
        return view('admin.products.index', compact('menus'));
    }

    // 3. Create: Form Tambah Menu
    public function create()
    {
        return view('admin.products.create');
    }

    // 4. Store: Simpan Menu Baru + Upload Gambar
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga'     => 'required|integer|min:1000',
            'gambar'    => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $file = $request->file('gambar');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $namaFile);

        SushiMenu::create([
            'nama_menu'      => $request->nama_menu,
            'kategori'       => $request->kategori,
            'deskripsi'      => $request->deskripsi,
            'harga'          => $request->harga,
            'gambar_url'     => '/images/' . $namaFile,
            'is_rekomendasi' => $request->has('is_rekomendasi') ? 1 : 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Menu sushi berhasil ditambahkan!');
    }

    // 5. Edit: Form Ubah Menu
    public function edit($id)
    {
        $menu = SushiMenu::findOrFail($id);
        return view('admin.products.edit', compact('menu'));
    }

    // 6. Update: Simpan Perubahan Menu
    public function update(Request $request, $id)
    {
        $menu = SushiMenu::findOrFail($id);

        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'harga'     => 'required|integer|min:1000',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pathGambar = $menu->gambar_url;

        if ($request->hasFile('gambar')) {
            if ($menu->gambar_url && File::exists(public_path($menu->gambar_url))) {
                File::delete(public_path($menu->gambar_url));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $pathGambar = '/images/' . $namaFile;
        }

        $menu->update([
            'nama_menu'      => $request->nama_menu,
            'kategori'       => $request->kategori,
            'deskripsi'      => $request->deskripsi,
            'harga'          => $request->harga,
            'gambar_url'     => $pathGambar,
            'is_rekomendasi' => $request->has('is_rekomendasi') ? 1 : 0,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Menu sushi berhasil diperbarui!');
    }

    // 7. Delete: Hapus Menu
    public function destroy($id)
    {
        $menu = SushiMenu::findOrFail($id);

        if ($menu->gambar_url && File::exists(public_path($menu->gambar_url))) {
            File::delete(public_path($menu->gambar_url));
        }

        $menu->delete();

        return redirect()->route('admin.products.index')->with('success', 'Menu sushi berhasil dihapus!');
    }

    // 8. Export PDF Daftar Menu
    public function exportPdf()
    {
        $menus = SushiMenu::all();
        $pdf = Pdf::loadView('admin.products.pdf', compact('menus'));
        return $pdf->download('laporan-menu-sushi-yay.pdf');
    }
}
