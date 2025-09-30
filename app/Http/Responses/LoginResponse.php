<?php

namespace App\Http\Responses;

use App\Services\TenantService;
use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;


class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $currentPanelId = Filament::getCurrentPanel()->getId();

        // This custom logic should ONLY run for the 'shop' panel
        if ($currentPanelId === 'shop') {
            $user = Auth::guard('shop')->user();

            // Handle Shop Owners
            if ($user->role === 'shop_owner') {
                if (!$user->shop) {
                    Auth::guard('shop')->logout();
                    return redirect()->route('filament.shop.auth.login')->withErrors([
                        'data.email' => 'No shop is assigned to this account.',
                    ]);
                }
                app(TenantService::class)->setTenant($user->shop);
                return redirect()->intended(Filament::getPanel('shop')->getUrl());
            }

            // Handle Admins & Super Admins logging in via the shop page
            if (in_array($user->role, ['admin', 'super_admin'])) {
                Auth::guard('shop')->logout();
                Auth::guard('admin')->login($user);
                return redirect()->intended(Filament::getPanel('admin')->getUrl());
            }

            // Block all other roles
            Auth::guard('shop')->logout();
            return redirect()->route('filament.shop.auth.login')->withErrors([
                'data.email' => 'You do not have permission to access this panel.',
            ]);
        }

        // For any other panel (like 'admin'), use the default Filament redirect.
        return redirect()->intended(Filament::getPanel($currentPanelId)->getUrl());
    }
}
