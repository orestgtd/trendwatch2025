<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration\Projections;

use App\Application\{
    Contracts\PositionRepositoryContract,
    Procedures\Expiration\Events\PositionExpired,
};

use App\Domain\{
    Position\ValueObjects\PositionQuantity,
};

final class ApplyExpirationToPosition
{
    public function __construct(
        private readonly PositionRepositoryContract $position_repository,
    ) {}

    public function handle(PositionExpired $event): void
    {
        $this->position_repository->updateQuantity(
            securityNumber: $event
                ->outcome
                ->getExpiredPosition()
                ->getSecurityNumber(),
            quantity: PositionQuantity::zero()
        );
    }
}
