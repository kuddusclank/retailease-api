<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'external_id',
        'role',
        'phone',
        'status',
        'profile_picture_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'string',
            'role' => 'string',
        ];
    }

    public function isRetailer(): bool
    {
        return $this->role === 'retailer';
    }

    public function isDeliveryPartner(): bool
    {
        return $this->role === 'delivery';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function kycVerification()
    {
        return $this->hasOne(KycVerification::class);
    }
}


