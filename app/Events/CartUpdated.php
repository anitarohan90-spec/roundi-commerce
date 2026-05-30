<?php

namespace App\Events;

use Illuminate\Queue\SerializesModels;

class CartUpdated
{
    use SerializesModels;

    public function __construct(
        public string $ownerId,
        public string $ownerType // 'user' or 'guest'
    ) {}
}


