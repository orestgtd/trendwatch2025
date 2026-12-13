<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Lookups;

use App\Application\Contracts\{
    PositionRepositoryContract,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
};

use App\Domain\Position\Active\{
    Builders\BuildPositionFromRecord,
    Model\Position,
    Outcome\PositionOutcome,
};

use App\Foundation\Result;

final class PositionLookup
{
    public function __construct(
        private readonly PositionRepositoryContract $repository
        ){}

    /**
     * @template T
     * @param callable(Position): Result<T> $onExists
     * @param callable(): Result<T> $onNotFound
     *
     * @return Result<T>
     */
    public function matchBySecurityNumber(
        SecurityNumber $securityNumber,
        callable $onExists,
        callable $onNotFound,
    ): Result {

        $persisted = $this->repository->findBySecurityNumber($securityNumber);

        return is_null($persisted)
            ? $onNotFound()
            : $onExists(BuildPositionFromRecord::from($persisted));
    }
}
