<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Projections;

use App\Application\Contracts\{
    PositionRepositoryContract,
    RealizedGainRepositoryContract,
};

use App\Application\Procedures\{
    ProcessTradeConfirmation\Events\PositionChanged,
};

use App\Domain\Position\{
    Active\Model\Position,
    Active\Outcome\DecreasedHolding,
    Active\Outcome\IncreasedHolding,
    Active\Outcome\NewPositionCreated,
    Active\Outcome\PositionOutcome,
};

use App\Domain\RealizedGain\{
    Outcome\NewRealizedGainCreated,
    Outcome\NoRealizedGain,
    Outcome\RealizedGainOutcome,
};

final class ApplyTradeToPosition
{
    public function __construct(
        private readonly PositionRepositoryContract $position_repository,
        private readonly RealizedGainRepositoryContract $realized_gain_repository,
    ) {}

    public function handle(PositionChanged $event): void
    {
        $this->tapOutcome($event->outcome);
    }

    private function tapOutcome(PositionOutcome $outcome): void
    {
        $this->persistOutcome($outcome);
        $this->processRealizedGainOutcome($outcome->getRealizedGainOutcome());
    }

    private function persistOutcome(PositionOutcome $outcome): void
    {
        $position = $outcome->getPosition();

        match(get_class($outcome)) {
            DecreasedHolding::class => $this->updatePosition($position),
            IncreasedHolding::class => $this->updatePosition($position),
            NewPositionCreated::class => $this->position_repository->insert($position),
            default => null,
        };
    }

    private function updatePosition(Position $position): void
    {
        $this->position_repository->updateHolding(
            $position->getSecurityNumber(),
            $position->getPositionQuantity(),
            $position->getTotalCost(),
            $position->getTotalProceeds(),
            $position->getRemainingBasis(),
        );
    }

    private function processRealizedGainOutcome(RealizedGainOutcome $outcome): void
    {
        match(get_class($outcome)) {
            NoRealizedGain::class => null,
            NewRealizedGainCreated::class => $this->realized_gain_repository->insert($outcome->getRealizedGainBasis()),
            default => null,
        };
    }
}
