<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Services;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Lookups\PositionLookup,
};

use App\Domain\{
    Confirmation\Model\Confirmation,
    Position\Active\Model\Position,
    Position\Active\Outcome\PositionOutcome,
};

use App\Foundation\Result;

final class PositionProcessor
{
    public function __construct(
        private PositionLookup $lookup,
    ) {}

    /** @return Result<PositionOutcome> */
    public function computePositionOutcome(Confirmation $confirmation): Result
    {
        return $this->lookup->matchBySecurityNumber(
            $confirmation->getSecurityNumber(),
            onNotFound: fn () => Position::open($confirmation),
            onExists: fn (Position $position) => $position->apply($confirmation),
        );
    }
}
