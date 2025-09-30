<?php

namespace App\Services\Traits;

use Illuminate\Support\Facades\Log;

trait HandlesTokenErrors
{
    protected function handleTokenError(string $provider, array $response, int $status)
    {
        Log::error("{$provider} token request failed", [
            'response' => $response,
            'status'   => $status,
        ]);

        session()->flash('error', "{$provider} token is missing. Please try again later.");

        return redirect('/shop'); // ✅ just return, no send(), no exit
    }
}
