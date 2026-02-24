<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    info: new OA\Info(
        title: "Money Tracker API",
        version: "1.0.0",
        description: "API documentation for Money Tracker"
    ),
    servers: [
        new OA\Server(
            url: "http://localhost:8000",
            description: "Local Server"
        )
    ]
)]
class OpenApi {}