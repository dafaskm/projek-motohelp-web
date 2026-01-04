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
        Schema::table('orders', function (Blueprint $table) {
            // Menambahkan kolom untuk sistem pembayaran
            $table->string('payment_method')->nullable()->after('status'); // Tunai atau Non-Tunai
            $table->string('payment_channel')->nullable()->after('payment_method'); // GoPay, OVO, DANA, Bank, dll
            $table->enum('payment_status', ['pending', 'paid'])->default('pending')->after('payment_channel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_channel', 'payment_status']);
        });
    }
};