<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction\Projections;

use App\Application\{
    Contracts\PositionRepositoryContract,
    Procedures\ProcessCorporateAction\Events\PositionConverted,
};

final class ApplyConversionToPosition
{
    public function __construct(
        private readonly PositionRepositoryContract $position_repository,
    ) {}

    public function handle(PositionConverted $event): void
    {
        $outgoing = $event->outcome->getPosition();

        $this->position_repository->updateHolding(
            $outgoing->getSecurityNumber(),
            $outgoing->getPositionQuantity(),
            $outgoing->getTotalCost(),
            $outgoing->getTotalProceeds(),
            $outgoing->getRemainingBasis(),
        );

        $this->position_repository->insert($event->outcome->getIncoming());
    }
}
