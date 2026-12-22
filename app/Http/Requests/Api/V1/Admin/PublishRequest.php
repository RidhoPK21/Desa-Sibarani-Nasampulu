<?php

namespace App\Http\Requests\Api\V1\Admin;

use App\Http\Requests\Api\V1\ApiRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PublishInput',
    required: ['is_published'],
    properties: [
        new OA\Property(property: 'is_published', type: 'boolean', example: true),
        new OA\Property(property: 'published_at', type: 'string', format: 'date-time', nullable: true, example: '2026-12-22 08:00:00'),
    ]
)]
class PublishRequest extends ApiRequest
{
    protected array $booleanFields = ['is_published'];

    public function rules(): array
    {
        return ['is_published' => ['required', 'boolean'], 'published_at' => ['nullable', 'date']];
    }
}
