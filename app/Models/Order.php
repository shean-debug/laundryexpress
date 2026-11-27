<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'no_hp',
        'total_price',
        'status'
    ];

    public function orderDetails() : HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
