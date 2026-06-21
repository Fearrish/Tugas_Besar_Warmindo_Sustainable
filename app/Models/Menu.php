<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu', 
        'harga', 
        'stok_harian', 
        'sisa_porsi', 
        'is_diskon_sustainable'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}