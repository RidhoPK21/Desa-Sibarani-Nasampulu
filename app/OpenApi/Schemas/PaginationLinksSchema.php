<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaginationLinks',
    properties: [
        new OA\Property(property: 'first', type: 'string', example: 'https://desa.test/api/v1/public/berita?page=1'),
        new OA\Property(property: 'last', type: 'string', example: 'https://desa.test/api/v1/public/berita?page=3'),
        new OA\Property(property: 'prev', type: 'string', nullable: true, example: null),
        new OA\Property(property: 'next', type: 'string', nullable: true, example: 'https://desa.test/api/v1/public/berita?page=2'),
    ]
)]
class PaginationLinksSchema {}
