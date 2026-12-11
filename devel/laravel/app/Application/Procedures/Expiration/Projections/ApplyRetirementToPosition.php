<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration\Projections;

use App\Application\{
    Contracts\PositionRepositoryContract,
    Procedures\Expiration\Events\PositionRetired,
};

final class ApplyRetirementToPosition
{
    public function __construct(
        private readonly PositionRepositoryContract $position_repository,
    ) {}

    public function handle(PositionRetired $event): void
    {
        $this->position_repository->retireHolding(
            $event->outcome->getRetiredPosition()->getSecurityNumber()
        );
    }
}
