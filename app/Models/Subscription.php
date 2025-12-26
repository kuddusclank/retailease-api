<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'store_id',
        'plan',
        'item_limit',
        'amount_kobo',
        'is_promo',
        'promo_ends_at',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected $casts = [
        'is_promo' => 'boolean',
        'promo_ends_at' => 'datetime',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'status' => 'string',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function getAmountNairaAttribute(): float
    {
        return $this->amount_kobo / 100;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}


