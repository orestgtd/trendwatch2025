<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Outcome;

use App\Domain\{
    Position\Active\Model\Position,
    Position\Active\Outcome\AbstractPositionOutcome,
    Position\Active\ValueObjects\RemainingCostAmount,
    RealizedGain\Outcome\NoRealizedGain,
};

final class ConvertedHolding extends AbstractPositionOutcome
{
    public function __construct(
        Position $position,
        private readonly Position $incoming,
        private readonly RemainingCostAmount $transferred,
    ) {
        parent::__construct($position);
    }

    public function getIncoming(): Position { return $this->incoming; }
    public function getTransferred(): RemainingCostAmount { return $this->transferred; }

    public function getRealizedGainOutcome(): NoRealizedGain
    {
        return NoRealizedGain::create();
    }
}
