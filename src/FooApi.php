<?php

declare(strict_types=1);

namespace FooProduct;

use OpenApi\Annotations\OpenApi;
use OpenApi\Attributes as OA;

#[OA\OpenApi(
    openapi: OpenApi::VERSION_3_1_0,
    info: new OA\Info(
        version: '2026-01-01',
        title: 'Example API',
        license: new OA\License(
            name: 'Proprietary',
            identifier: 'Proprietary',
        ),
    ),
    servers: [
        new OA\Server(
            url: "/api",
            description: 'Default Server',
        ),
    ],
    security: [
        [
            'bearerAuth' => [],
        ],
    ],
    components: new OA\Components(
        securitySchemes: [
            new OA\SecurityScheme(
                securityScheme: 'bearerAuth',
                type: 'http',
                description: 'Bearer Auth',
                bearerFormat: 'JWT',
                scheme: 'bearer',
            ),
        ],
    ),
)]
abstract readonly class FooApi {}
