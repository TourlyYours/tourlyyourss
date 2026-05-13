<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class SystemController extends Controller
{
    /**
     * Health check for API availability.
     *
     * @unauthenticated
     */
    #[OA\Get(
        path: '/ping',
        operationId: 'system.ping',
        tags: ['System'],
        security: [],
        responses: [
            new OA\Response(
                response: 200,
                description: 'API health payload',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'status', type: 'string', example: 'ok'),
                        new OA\Property(property: 'timestamp', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'version', type: 'string', example: 'v1'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function ping(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toISOString(),
            'version' => 'v1',
        ]);
    }
}
