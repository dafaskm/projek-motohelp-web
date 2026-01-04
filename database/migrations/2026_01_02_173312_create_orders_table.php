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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            
            
            
            $table->foreignId('montir_id')->nullable()->constrained('users')->onDelete('set null');

            
            $table->decimal('customer_lat', 10, 8);
            $table->decimal('customer_long', 11, 8);

            
            $table->decimal('montir_lat', 10, 8)->nullable();
            $table->decimal('montir_long', 11, 8)->nullable();

            
            $table->enum('status', ['pending', 'accepted', 'on_the_way', 'arrived', 'completed', 'cancelled'])
                  ->default('pending');

            
            $table->string('service_type'); 
            $table->text('problem_description')->nullable(); 
            $table->integer('total_price')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};