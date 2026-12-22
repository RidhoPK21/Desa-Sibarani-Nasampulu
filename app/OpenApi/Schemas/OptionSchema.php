<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Option',
    properties: [
        new OA\Property(property: 'value', type: 'string', example: 'berkala'),
        new OA\Property(property: 'label', type: 'string', example: 'Informasi Berkala'),
    ]
)]
class OptionSchema {}
