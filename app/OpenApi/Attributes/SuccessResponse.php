<?php

namespace App\OpenApi\Attributes;

use OpenApi\Attributes as OA;

// response sukses berformat envelope ApiResponse; data bisa objek, array, atau list ber-pagination
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class SuccessResponse extends OA\Response
{
    public function __construct(int $status = 200, string $description = 'Berhasil', ?string $schema = null, bool $list = false, bool $paginated = false, string $message = 'Berhasil')
    {
        $ref = $schema ? '#/components/schemas/'.$schema : null;

        $data = match (true) {
            $ref && ($list || $paginated) => new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: $ref)),
            $ref !== null => new OA\Property(property: 'data', ref: $ref),
            default => new OA\Property(property: 'data', type: 'object', nullable: true, example: null),
        };

        $properties = [
            new OA\Property(property: 'success', type: 'boolean', example: true),
            new OA\Property(property: 'message', type: 'string', example: $message),
            $data,
            new OA\Property(property: 'error_id', type: 'string', nullable: true, example: null),
            new OA\Property(property: 'errors', type: 'object', nullable: true, example: null),
        ];
        if ($paginated) {
            $properties[] = new OA\Property(property: 'links', ref: '#/components/schemas/PaginationLinks');
            $properties[] = new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta');
        }

        parent::__construct(response: $status, description: $description, content: new OA\JsonContent(properties: $properties));
    }
}
