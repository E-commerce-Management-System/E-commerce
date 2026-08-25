<!DOCTYPE html>
<html>
<body style="font-family: sans-serif;">
    <h2>Payment Confirmed</h2>
    <p>We've received your payment of <strong>{{ number_format($payment->amount, 2) }}</strong> via {{ strtoupper($payment->method) }}.</p>
    @if($payment->reference)
    <p>Reference: {{ $payment->reference }}</p>
    @endif
    <p>Your order is now being processed.</p>
</body>
</html>