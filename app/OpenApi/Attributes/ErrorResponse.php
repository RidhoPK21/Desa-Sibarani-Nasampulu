<?php

namespace App\OpenApi\Attributes;

use OpenApi\Attributes as OA;

// referensi ke response error standar di components/responses
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class ErrorResponse extends OA\Response
{
    private const MAP = [
        400 => 'BadRequest', 401 => 'Unauthorized', 403 => 'Forbidden', 404 => 'NotFound',
        409 => 'Conflict', 422 => 'ValidationError', 429 => 'TooManyRequests', 500 => 'ServerError',
    ];

    public function __construct(int $status)
    {
        parent::__construct(response: $status, ref: '#/components/responses/'.self::MAP[$status]);
    }
}
