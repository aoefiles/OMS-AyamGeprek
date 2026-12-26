<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Satu menu dimiliki oleh satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}