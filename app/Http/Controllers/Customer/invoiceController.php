<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\InvoiceService;
use App\Services\OrderService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected InvoiceService $invoiceService,
        protected OrderService $orderService
    ) {}

    public function download(Request $request, int $orderId)
    {
        $order = $this->orderService->findForCustomer($request->user()->id, $orderId);

        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        $pdf = $this->invoiceService->generatePdf($order);

        return $pdf->download("{$order->order_number}-invoice.pdf");
    }
}