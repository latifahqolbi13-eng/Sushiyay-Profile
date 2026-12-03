<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminContentController extends Controller
{
    // ================= 1. CRUD ARTIKEL / BERITA =================
    public function articlesIndex()
    {
        $articles = Article::latest()->get();
        return view('admin.contents.articles', compact('articles'));
    }

    public function articlesStore(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:200',
            'isi'    => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = time() . '_art_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama);
            $path = '/images/' . $nama;
        }

        Article::create(['judul' => $request->judul, 'isi' => $request->isi, 'gambar' => $path]);
        return back()->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function articlesUpdate(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $request->validate([
            'judul'  => 'required|string|max:200',
            'isi'    => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $article->gambar;
        if ($request->hasFile('gambar')) {
            if ($article->gambar && File::exists(public_path($article->gambar))) {
                File::delete(public_path($article->gambar));
            }
            $file = $request->file('gambar');
            $nama = time() . '_art_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama);
            $path = '/images/' . $nama;
        }

        $article->update(['judul' => $request->judul, 'isi' => $request->isi, 'gambar' => $path]);
        return back()->with('success', 'Artikel berhasil diperbarui!');
    }

    public function articlesDestroy($id)
    {
        $article = Article::findOrFail($id);
        if ($article->gambar && File::exists(public_path($article->gambar))) {
            File::delete(public_path($article->gambar));
        }
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus!');
    }

    // ================= 2. CRUD PROFIL PERUSAHAAN =================
    public function profilesIndex()
    {
        $profiles = Profile::latest()->get();
        return view('admin.contents.profiles', compact('profiles'));
    }

    public function profilesStore(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'deskripsi'       => 'required|string',
            'alamat'          => 'required|string|max:255',
            'kontak'          => 'required|string|max:100',
        ]);

        Profile::create($request->only('nama_perusahaan', 'deskripsi', 'alamat', 'kontak'));
        return back()->with('success', 'Profil perusahaan berhasil ditambahkan!');
    }

    public function profilesUpdate(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'deskripsi'       => 'required|string',
            'alamat'          => 'required|string|max:255',
            'kontak'          => 'required|string|max:100',
        ]);

        $profile->update($request->only('nama_perusahaan', 'deskripsi', 'alamat', 'kontak'));
        return back()->with('success', 'Profil perusahaan berhasil diperbarui!');
    }

    public function profilesDestroy($id)
    {
        Profile::findOrFail($id)->delete();
        return back()->with('success', 'Profil perusahaan berhasil dihapus!');
    }

    // ================= 3. CRUD GALERI =================
    public function galleriesIndex()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.contents.galleries', compact('galleries'));
    }

    public function galleriesStore(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:150',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $file = $request->file('gambar');
        $nama = time() . '_gal_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $nama);

        Gallery::create(['judul' => $request->judul, 'gambar' => '/images/' . $nama]);
        return back()->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    public function galleriesUpdate(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $request->validate([
            'judul'  => 'required|string|max:150',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $gallery->gambar;
        if ($request->hasFile('gambar')) {
            if ($gallery->gambar && File::exists(public_path($gallery->gambar))) {
                File::delete(public_path($gallery->gambar));
            }
            $file = $request->file('gambar');
            $nama = time() . '_gal_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $nama);
            $path = '/images/' . $nama;
        }

        $gallery->update(['judul' => $request->judul, 'gambar' => $path]);
        return back()->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function galleriesDestroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        if ($gallery->gambar && File::exists(public_path($gallery->gambar))) {
            File::delete(public_path($gallery->gambar));
        }
        $gallery->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus!');
    }
}
