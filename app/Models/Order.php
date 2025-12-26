<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'store_id',
        'customer_external_id',
        'customer_phone',
        'delivery_address',
        'total_amount_kobo',
        'delivery_fee_kobo',
        'status',
        'placed_at',
    ];

    protected $casts = [
        'placed_at' => 'datetime',
        'status' => 'string',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function getTotalAmountNairaAttribute(): float
    {
        return $this->total_amount_kobo / 100;
    }

    public function getDeliveryFeeNairaAttribute(): float
    {
        return $this->delivery_fee_kobo / 100;
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }
}


