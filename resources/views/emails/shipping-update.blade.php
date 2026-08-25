<!DOCTYPE html>
<html>
<body style="font-family: sans-serif;">
    <h2>Order Update: {{ $status }}</h2>
    <p>Your order <strong>{{ $order->order_number }}</strong> is now <strong>{{ $status }}</strong>.</p>
    @if($order->shippingAddress)
    <p>Shipping to: {{ $order->shippingAddress->receiver_name }}, {{ $order->shippingAddress->district }}, {{ $order->shippingAddress->province }}</p>
    @endif
</body>
</html>