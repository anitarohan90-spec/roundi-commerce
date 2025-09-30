<?php

namespace App\Models;

use App\Models\Traits\BelongsToShop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory,BelongsToShop;

    protected $fillable = [
        'header_id',
        'label',
        'type',
        'path', // canonical column
        'icon', // path relative to storage/app/public or public/
    ];

    public function header()
    {
        return $this->belongsTo(Header::class);
    }

    /**
     * Computed attribute used by blade: $contact->href
     */
    public function getHrefAttribute(): string
    {
        return match ($this->type) {
            'tel'    => "tel:{$this->path}",
            'mailto' => "mailto:{$this->path}",
            default  => $this->path,
        };
    }

    /**
     * Helper to get usable icon url (public storage or raw asset).
     */
    public function getIconUrlAttribute(): ?string
    {
        if (! $this->icon) {
            return null;
        }

        // If stored path already contains storage/ or http(s) return as-is
        if (str_starts_with($this->icon, 'http') || str_starts_with($this->icon, 'storage/')) {
            return asset($this->icon);
        }

        // Assume it's a path saved by the Filament FileUpload (public disk)
        return asset('storage/' . ltrim($this->icon, '/'));
    }
}
