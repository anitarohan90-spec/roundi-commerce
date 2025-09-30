<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Services\CartService;

class CartTokenController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Generate or return an existing guest cart token.
     */
    public function generate(): JsonResponse
    {
        $token = $this->cartService->ensureGuestToken();

        return response()->json([
            'token' => $token,
        ]);
    }
}
