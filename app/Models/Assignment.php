<?php

// app/Models/Assignment.php
namespace App\Models;

use App\Events\OrderUpdated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = ['driver_id', 'collection_point_id'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function collectionPoint(): BelongsTo
    {
        return $this->belongsTo(CollectionPoint::class);
    }


    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    







    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'assignment_order');
        // 🔹 pivot table: assignment_order (assignment_id, order_id)
    }

    /*
    |--------------------------------------------------------------------------
    | Model Events
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        // When assignment is created or updated
        static::saved(function (Assignment $assignment) {
            foreach ($assignment->orders as $order) {
                if ($order->status === 'paid') {
                    $order->update(['status' => 'assigned']);
                    broadcast(new OrderUpdated($order))->toOthers();
                }
            }
        });

        // If assignment is deleted, unassign orders
        static::deleted(function (Assignment $assignment) {
            foreach ($assignment->orders as $order) {
                $order->update(['status' => 'paid']); // reset to paid
                broadcast(new OrderUpdated($order))->toOthers();
            }
        });
    }
}
