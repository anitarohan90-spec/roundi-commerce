<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

// use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function invoice(Order $order)
    {
        $pdf = Pdf::loadView('pdf.invoice', compact('order'));
        return $pdf->download('invoice-' . $order->number . '.pdf');
    }

    public function success(Order $order)
    {
        return view('orders.success', compact('order'));
    }
}
