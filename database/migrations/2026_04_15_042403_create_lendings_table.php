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
        Schema::create('lendings', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama peminjam (Pak Acep, dsb)

            // Relasi ke tabel items (barang)
            $table->foreignId('Item_id')->constrained('items')->onDelete('cascade');

            // Relasi ke tabel users (siapa yang input/operator)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->integer('total'); // Jumlah barang yang dipinjam
            $table->text('notes')->nullable(); // Keterangan
            $table->dateTime('date'); // Tanggal pinjam
            $table->dateTime('returned_at')->nullable(); // Tanggal kembali (null jika belum kembali)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lendings');
    }
};
