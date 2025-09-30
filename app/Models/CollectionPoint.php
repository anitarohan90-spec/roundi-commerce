<?php
// app/Models/CollectionPoint.php
namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectionPoint extends Model
{
    use HasFactory,BelongsToShop;

    protected $fillable = ['name', 'address', 'latitude', 'longitude'];

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }


    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function orders()
{
    return $this->belongsToMany(Order::class, 'collection_point_order')
        ->withTimestamps();
}


    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
