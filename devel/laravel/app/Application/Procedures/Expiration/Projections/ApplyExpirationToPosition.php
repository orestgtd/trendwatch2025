<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration\Projections;

use App\Application\{
    Contracts\PositionRepositoryContract,
    Procedures\Expiration\Events\PositionExpired,
};

final class ApplyExpirationToPosition
{
    public function __construct(
        private readonly PositionRepositoryContract $position_repository,
    ) {}

    public function handle(PositionExpired $event): void
    {
        $this->position_repository->expireHolding(
            $event->outcome->getExpiredPosition()->getSecurityNumber()
        );
    }
}
