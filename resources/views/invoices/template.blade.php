<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice['invoice_number'] }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .totals-table td { border: none; padding: 3px 8px; }
        .text-right { text-align: right; }
        .section-title { font-weight: bold; margin-top: 15px; margin-bottom: 5px; }
        .grand-total { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>INVOICE</h1>
        <p>{{ $invoice['invoice_number'] }} — Issued: {{ $invoice['issued_at'] }}</p>
    </div>

    <table>
        <tr>
            <td width="50%">
                <div class="section-title">Bill To</div>
                {{ $invoice['customer']['name'] }}<br>
                {{ $invoice['customer']['email'] }}
            </td>
            <td width="50%">
                <div class="section-title">Order Info</div>
                Order #: {{ $invoice['order']['order_number'] }}<br>
                Status: {{ ucfirst($invoice['order']['status']) }}<br>
                Date: {{ $invoice['order']['created_at'] }}
            </td>
        </tr>
    </table>

    @if($invoice['shipping_address'])
    <div class="section-title">Ship To</div>
    <p>
        {{ $invoice['shipping_address']['receiver_name'] }} ({{ $invoice['shipping_address']['receiver_phone'] }})<br>
        {{ $invoice['shipping_address']['street_address'] }}, {{ $invoice['shipping_address']['village'] }},
        {{ $invoice['shipping_address']['commune'] }}, {{ $invoice['shipping_address']['district'] }},
        {{ $invoice['shipping_address']['province'] }}
    </p>
    @endif

    <div class="section-title">Items</div>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th class="text-right">Price</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice['items'] as $item)
            <tr>
                <td>{{ $item['product_name'] }}</td>
                <td>{{ $item['product_sku'] }}</td>
                <td class="text-right">{{ number_format($item['price'], 2) }}</td>
                <td class="text-right">{{ $item['quantity'] }}</td>
                <td class="text-right">{{ number_format($item['line_total'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table" style="width: 40%; margin-left: 60%;">
        <tr><td>Subtotal</td><td class="text-right">{{ number_format($invoice['totals']['subtotal'], 2) }}</td></tr>
        <tr><td>Discount @if($invoice['coupon_code']) ({{ $invoice['coupon_code'] }}) @endif</td><td class="text-right">-{{ number_format($invoice['totals']['discount_amount'], 2) }}</td></tr>
        <tr><td>Shipping Fee</td><td class="text-right">{{ number_format($invoice['totals']['shipping_fee'], 2) }}</td></tr>
        <tr class="grand-total"><td>Total</td><td class="text-right">{{ number_format($invoice['totals']['total'], 2) }}</td></tr>
    </table>

    @if($invoice['payment'])
    <div class="section-title">Payment</div>
    <p>
        Method: {{ strtoupper($invoice['payment']['method']) }}<br>
        Status: {{ ucfirst($invoice['payment']['status']) }}<br>
        @if($invoice['payment']['reference']) Reference: {{ $invoice['payment']['reference'] }}<br> @endif
        @if($invoice['payment']['paid_at']) Paid At: {{ $invoice['payment']['paid_at'] }} @endif
    </p>
    @endif
</body>
</html>