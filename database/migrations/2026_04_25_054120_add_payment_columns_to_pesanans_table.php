<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('metode_bayar')->nullable()->after('status');
            $table->string('payment_token')->nullable()->after('metode_bayar');
            $table->string('payment_url')->nullable()->after('payment_token');
        });
    }
    public function down(): void {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropColumn(['metode_bayar', 'payment_token', 'payment_url']);
        });
    }
};