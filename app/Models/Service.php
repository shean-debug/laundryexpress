<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'category',
        'price',
        'unit_type',
        'description'
    ];

    public function orderDetails() : HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
