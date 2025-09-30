<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            font-size: 12px;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #1762A5;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            font-size: 16px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
        }
        .grid {
            display: flex;
            justify-content: space-between;
        }
        .grid div {
            width: 48%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        table th {
            background: #f3f3f3;
        }
        .totals {
            margin-top: 15px;
            float: right;
            width: 300px;
        }
        .totals table td {
            text-align: right;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>Invoice</h1>
        <p>Order #{{ $order->number }}</p>
        <p>Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <!-- Customer Info -->
    <div class="section">
        <h2>Customer Information</h2>
        <div class="grid">
            <div>
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            </div>
            <div>
                <p><strong>Shipping Address:</strong></p>
                <p>{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="section">
        <h2>Order Items</h2>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price (KES)</th>
                    <th>Qty</th>
                    <th>Total (KES)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="totals">
        <table>
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td>KES {{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Tax (16%):</strong></td>
                <td>KES {{ number_format($order->tax, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Total:</strong></td>
                <td><strong>KES {{ number_format($order->total, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Thank you for shopping with us!</p>
        <p>If you have any questions, contact support@example.com</p>
    </div>

</body>
</html>
