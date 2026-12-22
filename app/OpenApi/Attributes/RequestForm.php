<?php

namespace App\OpenApi\Attributes;

use OpenApi\Attributes as OA;

// request body yang menerima application/json dan multipart/form-data sekaligus
#[\Attribute(\Attribute::TARGET_METHOD)]
class RequestForm extends OA\RequestBody
{
    public function __construct(string $schema, ?string $multipartSchema = null, string $description = '')
    {
        parent::__construct(
            description: $description ?: 'Kirim sebagai JSON, atau multipart/form-data bila menyertakan file. Untuk update via multipart gunakan POST + field _method=PUT.',
            required: true,
            content: [
                new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/'.$schema)),
                new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/'.($multipartSchema ?? $schema))),
            ],
        );
    }
}
