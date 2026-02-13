<?php

declare(strict_types=1);

namespace FooProduct;

use OpenApi\Attributes as OA;

#[OA\Schema(
    required: [
        'items',
    ],
)]
final readonly class FooRequest
{
    /**
     * @param array<positive-int, bool> $items
     */
    public function __construct(
        #[OA\Property(
            description: 'List of items for Foo',
            items: new OA\Items(
                type: 'boolean',
                maxItems: 16,
                minItems: 1,
            ),
        )]
        public array $items,
    ) {}
}
