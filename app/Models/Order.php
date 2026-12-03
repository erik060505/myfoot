<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_date',
        'total_price',
        'order_status',
        'customer_name',
        'customer_phone',
        'customer_address',
        'snap_token',
        'payment_type',
        'transaction_id',
        'paid_at',
        'midtrans_order_id',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
