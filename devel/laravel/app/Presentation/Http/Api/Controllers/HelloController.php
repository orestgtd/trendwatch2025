<?php

declare(strict_types=1);

namespace App\Presentation\Http\Api\Controllers;

use Illuminate\Http\JsonResponse;

class HelloController
{
    public function index(): JsonResponse
    {
        return response()->json(['message' => 'Hello from Laravel!']);
    }
}
