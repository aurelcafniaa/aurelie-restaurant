<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'no_hp',
        'alamat'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}