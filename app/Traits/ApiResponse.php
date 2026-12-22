<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

// format response api seragam: success, message, data, meta, links, error_id, errors
trait ApiResponse
{
    protected function successResponse(mixed $data = null, string $message = 'Berhasil', int $code = Response::HTTP_OK): JsonResponse
    {
        return response()->json(self::successPayload($data, $message), $code);
    }

    protected function createdResponse(mixed $data, string $message = 'Data berhasil dibuat'): JsonResponse
    {
        return $this->successResponse($data, $message, Response::HTTP_CREATED);
    }

    /** @param class-string<JsonResource> $resource */
    protected function paginatedResponse(LengthAwarePaginator $paginator, string $resource, string $message = 'Data berhasil diambil', array $extraMeta = []): JsonResponse
    {
        return response()->json(self::paginatedPayload($paginator, $resource, $message, $extraMeta));
    }

    /** @return array<string, mixed> */
    public static function successPayload(mixed $data = null, string $message = 'Berhasil'): array
    {
        if ($data instanceof JsonResource) {
            $data = $data->resolve(request());
        }

        return ['success' => true, 'message' => $message, 'data' => $data, 'meta' => null, 'error_id' => null, 'errors' => null];
    }

    /**
     * @param  class-string<JsonResource>  $resource
     * @return array<string, mixed>
     */
    public static function paginatedPayload(LengthAwarePaginator $paginator, string $resource, string $message = 'Data berhasil diambil', array $extraMeta = []): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data' => $resource::collection($paginator->getCollection())->resolve(request()),
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ] + $extraMeta,
            'error_id' => null,
            'errors' => null,
        ];
    }

    /** @return array<string, mixed> */
    public static function errorPayload(string $message, mixed $errors = null, ?string $errorId = null): array
    {
        return ['success' => false, 'message' => $message, 'data' => null, 'meta' => null, 'error_id' => $errorId, 'errors' => $errors];
    }

    protected function errorResponse(string $message, int $code = Response::HTTP_BAD_REQUEST, mixed $errors = null): JsonResponse
    {
        return response()->json(self::errorPayload($message, $errors), $code);
    }
}
