<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $notifications = $this->notificationService->listForUser($request->user(), $request->integer('per_page', 15));

        return $this->successResponse([
            'notifications'  => $notifications->items(),
            'unread_count'   => $this->notificationService->unreadCountForUser($request->user()),
            'pagination'     => [
                'current_page' => $notifications->currentPage(),
                'last_page'    => $notifications->lastPage(),
                'total'        => $notifications->total(),
            ],
        ], 'Notifications list');
    }

    public function markAsRead(Request $request, string $id)
    {
        $success = $this->notificationService->markAsRead($request->user(), $id);

        if (! $success) {
            return $this->errorResponse('Notification not found', 404);
        }

        return $this->successResponse(null, 'Notification marked as read');
    }

    public function markAllAsRead(Request $request)
    {
        $this->notificationService->markAllAsRead($request->user());

        return $this->successResponse(null, 'All notifications marked as read');
    }
}