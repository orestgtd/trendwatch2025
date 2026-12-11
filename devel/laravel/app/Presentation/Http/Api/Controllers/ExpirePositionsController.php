<?php

declare(strict_types=1);

namespace App\Presentation\Http\Api\Controllers;

use Illuminate\Http\{
    JsonResponse,
    Request,
};

use App\Application\{
    Procedures\Expiration\RetireExpirablePositions,
};

use App\Foundation\Date;

class ExpirePositionsController
{
    public function __construct(
        private readonly RetireExpirablePositions $usecase,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $asOf = Date::fromString($request->asof);

        $result = $this->usecase->handle($asOf);

        return response()->json([
            'data' => [
                'expired_count' => $result->retiredCount(),
            ],
        ]);
    }
}
