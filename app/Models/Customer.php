<?php
namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends ShopModel
{
    use HasFactory,BelongsToShop;
    protected $fillable = [
        'name', 'email', 'phone', 'city', 'address', 'latitude', 'longitude', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
