<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Admin\ActivityLogListRequest;
use App\Http\Requests\Api\V1\ListRequest;
use App\Models\ErrorLog;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\SuccessResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;
use Spatie\Activitylog\Models\Activity;

#[OA\Schema(
    schema: 'ActivityLog',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 101),
        new OA\Property(property: 'log_name', type: 'string', example: 'berita'),
        new OA\Property(property: 'event', type: 'string', nullable: true, example: 'updated'),
        new OA\Property(property: 'description', type: 'string', example: 'updated'),
        new OA\Property(property: 'subject_type', type: 'string', nullable: true, example: 'Berita'),
        new OA\Property(property: 'subject_id', type: 'string', nullable: true, example: '9d7b1c2e-2222-4a8f-9b1a-000000000001'),
        new OA\Property(property: 'causer', type: 'object', nullable: true, example: ['id' => '9d7b1c2e-1111-4a8f-9b1a-000000000001', 'name' => 'Admin Desa']),
        new OA\Property(property: 'properties', type: 'object', example: ['old' => ['judul' => 'Lama'], 'attributes' => ['judul' => 'Baru']]),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
#[OA\Schema(
    schema: 'ErrorLog',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '0193f1b2-8c1d-7a3e-9f00-1b2c3d4e5f60'),
        new OA\Property(property: 'method', type: 'string', example: 'POST'),
        new OA\Property(property: 'url', type: 'string', example: 'https://desa.test/api/v1/admin/berita'),
        new OA\Property(property: 'status_code', type: 'integer', example: 500),
        new OA\Property(property: 'exception', type: 'string', example: 'PDOException'),
        new OA\Property(property: 'message', type: 'string', example: 'SQLSTATE[HY000] ...'),
        new OA\Property(property: 'user', type: 'object', nullable: true, example: ['id' => '9d7b1c2e-1111-4a8f-9b1a-000000000001', 'name' => 'Admin Desa']),
        new OA\Property(property: 'ip_address', type: 'string', example: '10.0.0.5'),
        new OA\Property(property: 'stack_trace', description: 'Hanya pada detail', type: 'string', example: '#0 ...'),
        new OA\Property(property: 'payload', description: 'Hanya pada detail (field sensitif sudah dibuang)', type: 'object', example: ['judul' => 'Tes']),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-12-22T08:00:00+07:00'),
    ]
)]
class LogController extends ApiController
{
    #[OA\Get(path: '/api/v1/admin/activity-logs', summary: 'Log aktivitas (audit trail) perubahan data & login', description: 'Permission: activity-log.view', security: [['bearerAuth' => []]], tags: ['Admin - Log'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(name: 'log_name', in: 'query', required: false, schema: new OA\Schema(type: 'string'), examples: [
        new OA\Examples(example: 'auth', summary: 'Login/logout', value: 'auth'),
        new OA\Examples(example: 'berita', summary: 'Perubahan berita', value: 'berita'),
        new OA\Examples(example: 'users', summary: 'Perubahan pengguna', value: 'users'),
    ])]
    #[OA\Parameter(name: 'causer_id', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9d7b1c2e-1111-4a8f-9b1a-000000000001')]
    #[OA\Parameter(name: 'dari', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-12-01')]
    #[OA\Parameter(name: 'sampai', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-12-31')]
    #[SuccessResponse(schema: 'ActivityLog', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    public function activity(ActivityLogListRequest $request): JsonResponse
    {
        $logs = Activity::query()
            ->with('causer:id,name')
            ->when($request->validated('log_name'), fn ($q, $v) => $q->where('log_name', $v))
            ->when($request->validated('causer_id'), fn ($q, $v) => $q->where('causer_id', $v))
            ->when($request->validated('dari'), fn ($q, $v) => $q->where('created_at', '>=', $v.' 00:00:00'))
            ->when($request->validated('sampai'), fn ($q, $v) => $q->where('created_at', '<=', $v.' 23:59:59'))
            ->latest('id')
            ->paginate($request->perPage());

        $logs->setCollection($logs->getCollection()->map(fn (Activity $a) => [
            'id' => $a->id,
            'log_name' => $a->log_name,
            'event' => $a->event,
            'description' => $a->description,
            'subject_type' => $a->subject_type ? class_basename($a->subject_type) : null,
            'subject_id' => $a->subject_id,
            'causer' => $a->causer ? ['id' => $a->causer->getKey(), 'name' => $a->causer->name] : null,
            'properties' => $a->properties,
            'created_at' => $a->created_at?->toIso8601String(),
        ]));

        return $this->paginatedResponse($logs, JsonResource::class);
    }

    #[OA\Get(path: '/api/v1/admin/error-logs', summary: 'Daftar error server (5xx) yang tercatat', description: 'Permission: error-log.view', security: [['bearerAuth' => []]], tags: ['Admin - Log'])]
    #[OA\Parameter(ref: '#/components/parameters/Page')]
    #[OA\Parameter(ref: '#/components/parameters/PerPage')]
    #[OA\Parameter(ref: '#/components/parameters/Search')]
    #[SuccessResponse(schema: 'ErrorLog', paginated: true)]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    public function errors(ListRequest $request): JsonResponse
    {
        $logs = ErrorLog::query()
            ->with('user:id,name')
            ->select(['id', 'method', 'url', 'status_code', 'exception', 'message', 'user_id', 'ip_address', 'created_at'])
            ->when($request->search(), fn ($q, $s) => $q->where(fn ($w) => $w->where('id', $s)->orWhere('message', 'like', "%{$s}%")))
            ->latest()
            ->paginate($request->perPage());

        $logs->setCollection($logs->getCollection()->map(fn (ErrorLog $e) => $this->formatError($e, false)));

        return $this->paginatedResponse($logs, JsonResource::class);
    }

    #[OA\Get(path: '/api/v1/admin/error-logs/{id}', summary: 'Detail error (stack trace & payload)', description: 'Permission: error-log.view. Cari berdasarkan error_id yang dilaporkan user.', security: [['bearerAuth' => []]], tags: ['Admin - Log'])]
    #[OA\Parameter(ref: '#/components/parameters/Id')]
    #[SuccessResponse(schema: 'ErrorLog')]
    #[ErrorResponse(401)]
    #[ErrorResponse(403)]
    #[ErrorResponse(404)]
    public function errorDetail(ErrorLog $errorLog): JsonResponse
    {
        return $this->successResponse($this->formatError($errorLog->load('user:id,name'), true));
    }

    /** @return array<string, mixed> */
    private function formatError(ErrorLog $e, bool $detail): array
    {
        return [
            'id' => $e->id,
            'method' => $e->method,
            'url' => $e->url,
            'status_code' => $e->status_code,
            'exception' => $e->exception,
            'message' => $e->message,
            'user' => $e->user ? ['id' => $e->user->id, 'name' => $e->user->name] : null,
            'ip_address' => $e->ip_address,
            'created_at' => $e->created_at?->toIso8601String(),
        ] + ($detail ? ['stack_trace' => $e->stack_trace, 'payload' => $e->payload, 'user_agent' => $e->user_agent] : []);
    }
}
