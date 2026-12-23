<?php

declare(strict_types=1);

namespace App\Presentation\Http\Api\Controllers;

use Illuminate\Http\{
    JsonResponse,
    Request,
};

use App\Application\Procedures\ProcessCorporateAction\{
    Dto\ParsedCorporateActionData,
    ProcessCorporateAction,
};

use App\Presentation\{
    Parsers\CorporateActionRequestParser,
};

final class CorporateActionController
{
    public function __construct(
        private ProcessCorporateAction $usecase,
        private CorporateActionRequestParser $parser,
    ) {}

    public function store(Request $request): JsonResponse
    {
        return $this->parser->parse($request->all())
            ->bind(
                fn (ParsedCorporateActionData $parsed) => $this->usecase->handle($parsed)
            )
            ->match(
                fn () => $this->success(),
                fn (string $error) => $this->failure($error)
            );
    }

    private function success(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
        ]);
    }

    private function failure(string $error, int $code = 422): JsonResponse
    {
        return response()->json(
            [
                'error' => $error,
            ],
            $code
        );
    }
}
