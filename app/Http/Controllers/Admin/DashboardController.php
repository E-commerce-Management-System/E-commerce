<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function overview()
    {
        return $this->successResponse($this->dashboardService->overview(), 'Dashboard overview');
    }

    public function revenueChart(Request $request)
    {
        $data = $this->dashboardService->revenueChart(
            $request->input('period', 'day'),
            $request->input('from'),
            $request->input('to')
        );

        return $this->successResponse($data, 'Revenue chart data');
    }

    public function salesReport(Request $request)
    {
        $data = $this->dashboardService->salesReport(
            $request->input('from'),
            $request->input('to')
        );

        return $this->successResponse($data, 'Sales report');
    }

    public function productReport(Request $request)
    {
        $data = $this->dashboardService->productReport($request->integer('limit', 10));

        return $this->successResponse($data, 'Product report');
    }

    public function customerReport(Request $request)
    {
        $data = $this->dashboardService->customerReport($request->integer('limit', 10));

        return $this->successResponse($data, 'Customer report');
    }

    public function inventoryReport()
    {
        return $this->successResponse($this->dashboardService->inventoryReport(), 'Inventory report');
    }
    public function salesByProvince(Request $request)
    {
        $data = $this->dashboardService->salesByProvince(
            $request->input('from'),
            $request->input('to')
        );

        return $this->successResponse(
            $data,
            'Sales by province'
        );
    }
}