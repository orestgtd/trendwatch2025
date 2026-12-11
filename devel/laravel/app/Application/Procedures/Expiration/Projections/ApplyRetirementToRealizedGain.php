<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration\Projections;

use App\Application\{
    Contracts\RealizedGainRepositoryContract,
    Procedures\Expiration\Events\PositionRetired,
};

final class ApplyRetirementToRealizedGain
{
    public function __construct(
        private readonly RealizedGainRepositoryContract $realized_gain_repository,
    ) {}

    public function handle(PositionRetired $event): void
    {
        $realizedGainBasis = $event
            ->outcome
            ->getRealizedGainOutcome()
            ->getRealizedGainBasis();
        
        $this->realized_gain_repository->insert($realizedGainBasis);
    }
}
