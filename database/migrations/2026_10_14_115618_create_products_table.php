<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Bawaan
            
            // 6 KOLOM TAMBAHAN (Sesuai Ketentuan Tugas):
            $table->string('name');          // 1. Nama Produk
            $table->string('category');      // 2. Kategori
            $table->string('price');         // 3. Harga
            $table->text('description');     // 4. Deskripsi
            $table->string('image');         // 5. Path Gambar
            $table->decimal('rating', 2, 1); // 6. Rating (misal: 4.8, 5.0) -> PAS 6 KOLOM!
            
            $table->timestamps(); // Bawaan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};