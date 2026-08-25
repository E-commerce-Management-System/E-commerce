<?php

namespace App\Services;

use App\Models\Model as EloquentModelAlias;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as RequestFacade;

class ActivityLogService
{
    public function __construct(
        protected ActivityLogRepositoryInterface $activityLogRepository
    ) {}

    /**
     * B15-Step 3 — Central helper. Call this from anywhere to record an action.
     */
    public function log(string $action, string $description, ?Model $subject = null, ?array $properties = null): void
    {
        $causer = Auth::user();

        $this->activityLogRepository->create([
            'causer_id'    => $causer?->id,
            'causer_type'  => $causer ? $causer::class : null,
            'subject_id'   => $subject?->id,
            'subject_type' => $subject ? $subject::class : null,
            'action'       => $action,
            'description'  => $description,
            'properties'   => $properties,
            'ip_address'   => RequestFacade::ip(),
        ]);
    }

    public function listFiltered(array $filters, int $perPage = 15)
    {
        return $this->activityLogRepository->filtered($filters, $perPage);
    }
}