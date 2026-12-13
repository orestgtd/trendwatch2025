<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Services;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Lookups\PositionLookup,
};

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Position\Active\Model\Position,
};

use App\Foundation\Result;

final class AssignmentService
{
    public function __construct(
        private PositionLookup $lookup,
    ) {}

    /** @return Result<Position> */
    public function findOptionToRetire(SecurityNumber $option): Result
    {
        return $this->lookup->matchBySecurityNumber(
            $option,
            onExists: fn (Position $position) => Result::success($position),
            onNotFound: fn () => Result::failure("Assigned option {$option} has no open position"),
        );
    }
}
