<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'montir_id',
        'customer_lat',
        'customer_long',

        'location_notes',     
        'montir_lat',

        'montir_long',
        'status',
        'service_type',

        'motor_type',         
        'motor_year',         
        'problem_photo',      

        'problem_description',
        'total_price',
        'payment_method', 
        'payment_channel',
        'payment_status',
    ];

    /**
     * Relasi: Pesanan ini dimiliki oleh seorang Customer (User).
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Relasi: Pesanan ini ditangani oleh seorang Montir (User).
     */
    public function montir()
    {
        return $this->belongsTo(User::class, 'montir_id');
    }
}