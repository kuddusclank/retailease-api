<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'order_id',
        'delivery_partner_id',
        'delivery_fee_kobo',
        'partner_earnings_kobo',
        'platform_commission_kobo',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'status' => 'string',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function deliveryPartner()
    {
        return $this->belongsTo(User::class, 'delivery_partner_id');
    }

    public function getDeliveryFeeNairaAttribute(): float
    {
        return $this->delivery_fee_kobo / 100;
    }

    public function getPartnerEarningsNairaAttribute(): float
    {
        return $this->partner_earnings_kobo / 100;
    }

    public function getPlatformCommissionNairaAttribute(): float
    {
        return $this->platform_commission_kobo / 100;
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'delivered');
    }
}


