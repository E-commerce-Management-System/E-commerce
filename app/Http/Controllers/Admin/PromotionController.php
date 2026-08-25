<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BroadcastPromotionRequest;
use App\Services\NotificationService;
use App\Traits\ApiResponseTrait;

class PromotionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function broadcast(BroadcastPromotionRequest $request)
    {
        $count = $this->notificationService->broadcastPromotion(
            $request->validated('title'),
            $request->validated('message'),
            $request->validated('coupon_code')
        );

        return $this->successResponse(['sent_to' => $count], 'Promotion broadcast sent');
    }
}