<?php
// app/Http/Controllers/SsoController.php
namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\User;
use App\Services\Tenant;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Firebase\JWT\JWT; // Example library
use Firebase\JWT\Key;

class SsoController extends Controller
{
    public function handle(Request $request, TenantService $tenant)
    {
        $token = $request->input('token');
        $secretKey = config('services.roundi.sso_secret');

        try {
            $payload = JWT::decode($token, new Key($secretKey, 'HS256'));
        } catch (\Exception $e) {
            abort(403, 'Invalid or expired token.');
        }

        // Find or create the user based on the token payload
        $user = User::firstOrCreate(
            ['email' => $payload->email],
            ['name' => $payload->name, 'password' => bcrypt(str()->random(16))]
        );

        // Find the shop and associate it with the user if needed
        $shop = Shop::where('slug', $payload->shop_slug)->firstOrFail();
        if (!$user->shop) {
             $user->shop()->associate($shop)->save(); // Or based on owner_id
        }

        // Log the user in and set the tenant context
        Auth::login($user);
        $tenant->setCurrentShop($shop);

        return redirect()->route('filament.shop.pages.dashboard');
    }
}
