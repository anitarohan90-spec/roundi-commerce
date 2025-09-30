<?php

// app/Http/Controllers/PaymentController.php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Handle payment initialization (Mpesa or Pesapal).
     */
    public function pay(Request $request, CartService $cart, CheckoutService $checkout, PaymentService $payments)
    {
        $validatedData = $request->validate([
            'payment_method' => 'required|string|in:stripe,paypal,mpesa', // Customize allowed methods
            'name'           => 'required_if:user,null|string|max:255',
            'email'          => 'required_if:user,null|email|max:255',
            'shipping_address' => 'required|string',
            'phone'          => 'required|string',
            'user'           => 'nullable|exists:users,id',

        ]);


        // ✅ Retrieve items from the cart
        $items = $cart->getCartItems();

        // ✅ Create a new pending order using the updated CheckoutService
        $order = $checkout->createOrder(Auth::user(), $items, $validatedData);

        // ✅ Start the payment process
        $resp = $payments->start($order, $validatedData['method'], [
            'phone'      => $validatedData['phone'],
            'email'      => $request->user()?->email,
            'first_name' => $request->user()?->name ?? 'Customer',
        ]);

        // ✅ If payment requires redirect (e.g. Pesapal web checkout)
        if (($resp['type'] ?? null) === 'redirect') {
            return redirect()->away($resp['redirect']);
        }

        // ✅ Otherwise (e.g. Mpesa STK Push)
        return redirect()
            ->route('orders.show', $order)
            ->with('info', $resp['message'] ?? 'Awaiting authorization...');
    }

    /**
     * Callback handler for Mpesa.
     */
    public function mpesaCallback(Request $request, PaymentService $payments)
    {
        $order = $payments->handleCallback('mpesa', $request->all());

        return response()->json([
            'ok'    => true,
            'order' => $order?->order_number,
        ]);
    }

    /**
     * Callback handler for Pesapal (user returns to site).
     */
    public function pesapalCallback(Request $request, PaymentService $payments)
    {
        $order = $payments->handleCallback('pesapal', $request->all());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Payment updated.');
    }

    /**
     * Pesapal IPN (server-to-server).
     * Must return 200 quickly.
     */
    public function pesapalIpn(Request $request, PaymentService $payments)
    {
        $payments->handleCallback('pesapal', $request->all());

        return response()->json(['received' => true]);
    }
}
