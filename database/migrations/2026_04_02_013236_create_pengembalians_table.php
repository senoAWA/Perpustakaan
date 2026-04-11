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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->onDelete('cascade')->onUpdate('cascade'); 
            $table->enum('jenis', ['terlambat', 'rusak', 'hilang'])->nullable();
            $table->enum('status',['menunggu_konfirmasi', 'menunggu_pembayaran', 'selesai'])->nullable();
            $table->integer('nominal')->nullable();
            $table->integer('jumlah_bayar')->nullable();
            $table->integer('denda')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
