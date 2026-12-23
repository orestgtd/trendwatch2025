<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction\Services;

use App\Application\Procedures\{
    ProcessCorporateAction\Dto\ParsedCorporateActionData,
    ProcessTradeConfirmation\Lookups\PositionLookup,
};

use App\Domain\Position\Active\{
    Model\Position,
    Outcome\ConvertedHolding,
};

use App\Foundation\Result;

final class ConversionService
{
    public function __construct(
        private PositionLookup $lookup,
    ) {}

    /** @return Result<ConvertedHolding> */
    public function convert(ParsedCorporateActionData $action): Result
    {
        return $this->lookup->matchBySecurityNumber(
            $action->fromSecurityNumber,
            onExists: fn (Position $position) => $position->toConverted(
                $action->toSecurityNumber,
                $action->toDescription,
                $action->toQuantity,
            ),
            onNotFound: fn () => Result::failure(
                "Security {$action->fromSecurityNumber}: No position to convert."
            ),
        );
    }
}
