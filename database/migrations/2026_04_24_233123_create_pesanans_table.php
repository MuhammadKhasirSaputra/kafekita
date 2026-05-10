<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('kode_pesanan')->unique();
            $table->string('nama_pelanggan', 100);
            $table->enum('status', ['pending', 'diproses', 'sedang_dibuat', 'selesai', 'dibatalkan'])->default('pending');
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('pajak', 10, 2)->default(0);
            $table->decimal('total_bayar', 10, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};