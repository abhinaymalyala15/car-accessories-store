<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        h1 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        .meta { color: #666; font-size: 0.9rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { padding: 0.5rem; text-align: left; border-bottom: 1px solid #eee; }
        th { font-weight: 600; }
        .total { font-weight: bold; font-size: 1.1rem; }
        .address { margin-top: 1rem; padding: 1rem; background: #f5f5f5; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>Thank you for your order</h1>
    <p class="meta">Order #{{ $order->id }} · {{ $order->created_at->format('d M Y H:i') }}</p>

    <p>Hi {{ $order->name }},</p>
    <p>We've received your order and will process it soon.</p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Product' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>₹{{ number_format($item->price, 2) }}</td>
                <td>₹{{ number_format($item->quantity * $item->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p class="total">Total: ₹{{ number_format($order->total_amount, 2) }}</p>

    <div class="address">
        <strong>Delivery address</strong><br>
        {{ $order->name }}<br>
        {{ $order->address }}<br>
        {{ $order->city }}, {{ $order->state }} – {{ $order->pincode }}<br>
        Phone: {{ $order->phone }}<br>
        Email: {{ $order->email }}
    </div>

    <p style="margin-top: 1.5rem;"><a href="{{ $signedUrl }}" style="color: #ea580c; font-weight: 600;">View your order online</a> (link valid for 7 days).</p>
    <p style="margin-top: 1rem;">If you have any questions, reply to this email or contact us.</p>
    <p>— {{ config('app.name') }}</p>
</body>
</html>
