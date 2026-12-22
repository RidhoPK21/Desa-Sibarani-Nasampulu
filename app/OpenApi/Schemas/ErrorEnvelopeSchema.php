<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ErrorEnvelope',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: false),
        new OA\Property(property: 'message', type: 'string', example: 'Pesan error'),
        new OA\Property(property: 'data', type: 'object', nullable: true, example: null),
        new OA\Property(property: 'meta', type: 'object', nullable: true, example: null),
        new OA\Property(property: 'error_id', type: 'string', nullable: true, example: null),
        new OA\Property(property: 'errors', type: 'object', nullable: true, example: null),
    ]
)]
class ErrorEnvelopeSchema {}
