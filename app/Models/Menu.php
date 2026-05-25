<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nama_menu',
        'gambar',
        'harga',
        'kategori',
        'stok'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}