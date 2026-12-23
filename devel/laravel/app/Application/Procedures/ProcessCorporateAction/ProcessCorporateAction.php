<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction;

use App\Application\EventManager;

use App\Application\Procedures\ProcessCorporateAction\{
    Dto\ParsedCorporateActionData,
    Events\PositionConverted,
    Services\ConversionService,
};

use App\Domain\{
    Position\Active\Outcome\ConvertedHolding,
};

use App\Foundation\Result;

final class ProcessCorporateAction
{
    public function __construct(
        private readonly ConversionService $conversionService,
        private readonly EventManager $eventManager,
    ) {}

    /** @return Result<ConvertedHolding> */
    public function handle(ParsedCorporateActionData $parsed): Result
    {
        return $this->conversionService->convert($parsed)
            ->onSuccess(fn (ConvertedHolding $converted) => $this->eventManager->record(
                new PositionConverted($converted)
            )
        );
    }
}
