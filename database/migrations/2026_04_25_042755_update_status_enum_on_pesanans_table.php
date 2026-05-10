<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update ENUM agar mencakup semua nilai yang dipakai di aplikasi
        DB::statement("ALTER TABLE pesanans MODIFY COLUMN status ENUM(
            'menunggu',
            'diproses',
            'selesai',
            'dibatalkan',
            'pending',
            'sedang_dibuat'
        ) NOT NULL DEFAULT 'menunggu'");

        // Migrasi data lama: ubah 'pending' → 'menunggu'
        DB::statement("UPDATE pesanans SET status = 'menunggu' WHERE status = 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pesanans MODIFY COLUMN status ENUM(
            'pending',
            'diproses',
            'sedang_dibuat',
            'selesai',
            'dibatalkan'
        ) NOT NULL DEFAULT 'pending'");
    }
};