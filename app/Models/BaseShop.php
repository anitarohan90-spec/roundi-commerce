<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToShop;
class BaseShop extends Model
{

    use HasFactory,BelongsToShop;

    protected $fillable = [
        'name',
    ];
}
