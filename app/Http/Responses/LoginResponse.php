<?php

namespace App\Http\Responses;

use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $currentPanelId = Filament::getCurrentPanel()->getId();

        if ($currentPanelId === 'shop') {
            /** @var \App\Models\User $user */
            $user = Auth::guard('shop')->user();

            // 🧭 Shop Owner login
            if ($user->isShopOwner()) {
                $shop = $user->ownedShop;

                if (! $shop) {
                    Auth::guard('shop')->logout();

                    return redirect()->route('filament.shop.auth.login')->withErrors([
                        'data.email' => 'No shop is assigned to this account.',
                    ]);
                }

                // ✅ Just redirect to the panel with tenant
                return redirect()->to(
                    Filament::getPanel('shop')->getUrl(tenant: $shop)
                );
            }

            // 🧭 Admin / Super Admin login on shop panel → redirect to admin panel
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                Auth::guard('shop')->logout();
                Auth::guard('admin')->login($user);

                return redirect()->intended(
                    Filament::getPanel('admin')->getUrl()
                );
            }

            // 🚫 Block any other roles
            Auth::guard('shop')->logout();

            return redirect()->route('filament.shop.auth.login')->withErrors([
                'data.email' => 'You do not have permission to access this panel.',
            ]);
        }

        // For other panels (e.g., 'admin'), use default redirect
        return redirect()->intended(
            Filament::getPanel($currentPanelId)->getUrl()
        );
    }
}
