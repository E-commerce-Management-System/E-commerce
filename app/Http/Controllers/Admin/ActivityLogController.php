<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Services\ActivityLogService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['causer_id', 'action', 'subject_type', 'date_from', 'date_to']);

        $logs = $this->activityLogService->listFiltered($filters, $request->integer('per_page', 15));

        return $this->successResponse(
            ActivityLogResource::collection($logs)->response()->getData(true),
            'Activity log list'
        );
    }
}