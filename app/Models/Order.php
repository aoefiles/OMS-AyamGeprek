<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Satu pesanan (Order) memiliki banyak detail pesanan
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}