<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Satu detail pesanan dimiliki oleh satu pesanan (Order)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Satu detail pesanan merujuk pada satu menu makanan
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}