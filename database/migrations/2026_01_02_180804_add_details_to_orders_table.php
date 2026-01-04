<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Menambahkan kolom yang dibutuhkan form dashboard
            $table->string('motor_type')->nullable()->after('service_type'); 
            $table->integer('motor_year')->nullable()->after('motor_type'); 
            $table->string('location_notes')->nullable()->after('customer_long'); 
            $table->string('problem_photo')->nullable()->after('location_notes'); 
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['motor_type', 'motor_year', 'location_notes', 'problem_photo']);
        });
    }
};