<!DOCTYPE html>
<html>
<body style="font-family: sans-serif;">
    <h2>Thank you for your order, {{ $order->customer->name }}!</h2>
    <p>Your order <strong>{{ $order->order_number }}</strong> has been placed successfully.</p>
    <p>Total: <strong>{{ number_format($order->total, 2) }}</strong></p>
    <p>Your invoice is attached to this email as a PDF.</p>
</body>
</html>