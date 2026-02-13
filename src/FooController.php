<?php

declare(strict_types=1);

namespace FooProduct;

use OpenApi\Attributes as OA;

final readonly class FooController
{
    #[OA\Post(
        path: '/foo',
        operationId: 'fooStuff',
        description: 'Very descriptive text.',
        summary: 'Create Foo',
        requestBody: new OA\RequestBody(
            description: 'Foo Request',
            required: true,
            content: [
                new OA\JsonContent(ref: FooRequest::class),
            ],
        ),
        tags: ['Foo Section'],
        responses: [
            new OA\Response(ref: FooResponse::class, response: 200),
            new OA\Response(ref: FooErrorResponse::class, response: 400),
        ],
    )]
    public function __invoke(): void {}
}
