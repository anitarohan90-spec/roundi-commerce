<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasLabel, HasColor
{
    case PAID      = 'paid';
    case ASSIGNED  = 'assigned';
    case ENROUTE   = 'enroute';
    case DELIVERED = 'delivered';
    case PENDING   = 'pending';
    case COMPLETED = 'completed'; 
    case PROCESSING = 'processing'; 
    case CANCELLED = 'cancelled'; 
    case SHIPPED   = 'shipped';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PAID      => 'Paid',
            self::ASSIGNED  => 'Assigned',
            self::ENROUTE   => 'Enroute',
            self::DELIVERED => 'Delivered',
            self::PENDING   => 'Pending',
            self::COMPLETED => 'Completed',
            self::PROCESSING => 'Processing',
            self::CANCELLED => 'Cancelled',
            self::SHIPPED   => 'Shipped',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::PAID      => 'gray',
            self::ASSIGNED  => 'warning',
            self::ENROUTE   => 'info',
            self::DELIVERED => 'success',
            self::PENDING   => 'primary',
            self::COMPLETED => 'success', 
            self::PROCESSING => 'warning', 
            self::CANCELLED => 'danger',
            self::SHIPPED   => 'success',
        };
    }
}

