<?php

namespace App\Http\Controllers\AuditLogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuditLogs\ListAuditLogsRequest;
use App\Http\Resources\AuditLogResource;
use App\Models\AuditLog;
use App\Services\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class AuditLogController extends Controller
{
    /**
     * List audit logs with optional filters.
     */
    public function index(ListAuditLogsRequest $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', AuditLog::class);

        $filters = $request->validated();
        $query = AuditLog::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (! empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (! empty($filters['actor_id'])) {
            $query->where('actor_id', $filters['actor_id']);
        }

        if (! empty($filters['auditable_type'])) {
            $query->where('auditable_type', $filters['auditable_type']);
        }

        if (! empty($filters['auditable_id'])) {
            $query->where('auditable_id', $filters['auditable_id']);
        }

        if (! empty($filters['from'])) {
            $query->where('created_at', '>=', Carbon::parse($filters['from'])->startOfDay());
        }

        if (! empty($filters['to'])) {
            $query->where('created_at', '<=', Carbon::parse($filters['to'])->endOfDay());
        }

        $paginator = $query->paginate((int) ($filters['per_page'] ?? 20));

        return ApiResponse::success(
            [
                'items' => AuditLogResource::collection($paginator->items())->resolve($request),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'last_page' => $paginator->lastPage(),
                    'total' => $paginator->total(),
                ],
            ],
            'Audit logs retrieved successfully',
        );
    }

    /**
     * Retrieve a single audit log record.
     */
    public function show(Request $request, AuditLog $auditLog): JsonResponse
    {
        Gate::forUser($request->user())->authorize('view', $auditLog);

        return ApiResponse::success(
            new AuditLogResource($auditLog),
            'Audit log retrieved successfully',
        );
    }
}
