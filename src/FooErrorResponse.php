<?php

declare(strict_types=1);

namespace FooProduct;

use OpenApi\Attributes as OA;

#[OA\Response(
    content: new OA\MediaType(
        mediaType: 'application/json',
        schema: new OA\Schema(
            required: [
                'data',
            ],
            properties: [
                new OA\Property(
                    property: 'data',
                    type: 'string',
                ),
            ],
        ),
    ),
)]
final readonly class FooErrorResponse
{
}
