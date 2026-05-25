<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koki extends Model
{
    protected $fillable = [
        'nama_koki',
        'no_hp',
        'shift'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}