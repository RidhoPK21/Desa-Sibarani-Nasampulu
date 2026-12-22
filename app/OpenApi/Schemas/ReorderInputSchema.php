<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ReorderInput',
    required: ['ids'],
    properties: [
        new OA\Property(property: 'ids', description: 'Daftar id sesuai urutan baru (index 0 = urutan pertama)', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'), example: ['9d7b1c2e-1111-4a8f-9b1a-000000000001', '9d7b1c2e-1111-4a8f-9b1a-000000000002']),
    ]
)]
class ReorderInputSchema {}
