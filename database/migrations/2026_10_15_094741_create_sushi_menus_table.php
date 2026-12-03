<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('sushi_menus', function (Blueprint $table) {
        $table->id();
        // 6 Field Wajib Tambahan sesuai kriteria tugas:
        $table->string('nama_menu');          // Field 1
        $table->string('kategori');           // Field 2 (cth: Sushi Roll, Bento)
        $table->text('deskripsi');            // Field 3
        $table->integer('harga');             // Field 4
        $table->string('gambar_url');         // Field 5 (Untuk link gambar online)
        $table->boolean('is_rekomendasi');    // Field 6 (Status menu andalan)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sushi_menus');
    }
};
