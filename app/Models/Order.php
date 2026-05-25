<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'no_pesanan',
        'customer_id',
        'koki_id',
        'jenis_pesanan',
        'table_id',
        'status',
        'total_harga',
        'tanggal_pesanan',
        'selesai_pada'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function koki()
    {
        return $this->belongsTo(Koki::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function table()
{
    return $this->belongsTo(Table::class);
}
}