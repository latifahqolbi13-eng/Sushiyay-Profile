<?php

namespace App\Http\Controllers;

use App\Models\SushiMenu;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index() {
        return view('pages.home');
    }

    public function about() {
        return view('pages.about');
    }

    public function catalog() {
        // Mengambil seluruh data menu sushi dari database seeder
        $daftarMenu = SushiMenu::all();
        return view('pages.catalog', compact('daftarMenu'));
    }

    public function contact() {
        return view('pages.contact');
    }
        public function developer() {
        return view('pages.developer');
    }

}
