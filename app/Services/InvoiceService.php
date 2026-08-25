<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    /**
     * B17-Step 1 — Build the invoice data shape from an Order.
     */
    public function buildData(Order $order): array
    {
        $order->loadMissing(['items', 'customer', 'payment', 'shippingAddress']);

        return [
            'invoice_number' => 'INV-'.$order->order_number,
            'issued_at'      => now()->toDateTimeString(),
            'order'          => [
                'order_number' => $order->order_number,
                'status'       => $order->status,
                'created_at'   => $order->created_at,
            ],
            'customer'       => [
                'name'  => $order->customer?->name,
                'email' => $order->customer?->email,
            ],
            'shipping_address' => $order->shippingAddress ? [
                'receiver_name'  => $order->shippingAddress->receiver_name,
                'receiver_phone' => $order->shippingAddress->receiver_phone,
                'province'       => $order->shippingAddress->province,
                'district'       => $order->shippingAddress->district,
                'commune'        => $order->shippingAddress->commune,
                'village'        => $order->shippingAddress->village,
                'street_address' => $order->shippingAddress->street_address,
            ] : null,
            'items' => $order->items->map(fn ($item) => [
                'product_name' => $item->product_name,
                'product_sku'  => $item->product_sku,
                'price'        => (float) $item->price,
                'quantity'     => $item->quantity,
                'line_total'   => (float) $item->line_total,
            ])->toArray(),
            'payment' => $order->payment ? [
                'method'    => $order->payment->method,
                'status'    => $order->payment->status,
                'reference' => $order->payment->reference,
                'paid_at'   => $order->payment->paid_at,
            ] : null,
            'totals' => [
                'subtotal'         => (float) $order->subtotal,
                'discount_amount'  => (float) $order->discount_amount,
                'shipping_fee'     => (float) $order->shipping_fee,
                'total'            => (float) $order->total,
            ],
            'coupon_code' => $order->coupon_code,
        ];
    }

    /**
     * B17-Step 2 — Generate the PDF binary from the invoice data.
     */
    public function generatePdf(Order $order)
    {
        $data = $this->buildData($order);

        return Pdf::loadView('invoices.template', ['invoice' => $data]);
    }
}