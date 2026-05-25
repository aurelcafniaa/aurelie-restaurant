<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [

        'nomor_meja',
        'lantai',
        'tipe',
        'status'

    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}