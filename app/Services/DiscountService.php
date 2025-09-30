<?php

namespace App\Services;

class DiscountService
{
    /**
     * List of valid discount codes and their discount rates.
     * Example: 'SAVE10' => 0.10 (10% off)
     */
    private array $validCodes = [
        'SAVE10'     => 0.10,
        'DISCOUNT10' => 0.10,
        'WELCOME20'  => 0.20,
    ];

    /**
     * Check if a discount code is valid and return discount percentage.
     */
    public function validateCode(string $code): ?float
    {
        $code = strtoupper(trim($code));

        return $this->validCodes[$code] ?? null;
    }

    /**
     * Calculate discount amount for a given subtotal and code.
     */
    public function calculateDiscount(float $subtotal, string $code): ?float
    {
        $rate = $this->validateCode($code);

        return $rate ? $subtotal * $rate : null;
    }
}
