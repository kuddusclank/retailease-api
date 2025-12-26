<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'store_id',
        'name',
        'description',
        'price',
        'sku',
        'quantity',
        'is_available',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}

