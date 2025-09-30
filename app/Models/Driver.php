<?php
namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Driver extends ShopModel
{
    use HasFactory,BelongsToShop;

    protected $fillable = [
        'user_id',
        'license_number',
        'vehicle_type',
        'vehicle_plate',
        'collection_point_id',
        'latitude',
        'longitude',
        'address',
        'is_online',
    ];

    protected $casts = [
        'latitude'  => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_online' => 'boolean',
    ];

    // app/Models/Driver.php

    public function collectionPoint()
    {
        return $this->belongsTo(CollectionPoint::class);
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }





    // 🔥 Helpers (safe fallback if user missing)
    public function getNameAttribute(): string
    {
        return $this->user?->name ?? 'Unknown';
    }

    public function getEmailAttribute(): ?string
    {
        return $this->user?->email;
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->user?->phone;
    }
}
