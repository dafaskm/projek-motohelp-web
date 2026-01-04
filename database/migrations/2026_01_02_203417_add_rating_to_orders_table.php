<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom rating dan ulasan.
     */
    public function up(): void
    {
        
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                
                $table->tinyInteger('rating')->nullable()->after('status'); 
                
                
                $table->text('review')->nullable()->after('rating');
            });
        }
    }

    /**
     * Batalkan migrasi (Rollback).
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            
            if (Schema::hasColumn('orders', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('orders', 'review')) {
                $table->dropColumn('review');
            }
        });
    }
};