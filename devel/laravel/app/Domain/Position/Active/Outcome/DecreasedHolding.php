<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Outcome;

use App\Domain\Position\Active\{
    Model\Position,
    Outcome\AbstractPositionOutcome,
};
 
use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    Outcome\NewRealizedGainCreated,
    Outcome\RealizedGainOutcome,
};

final class DecreasedHolding extends AbstractPositionOutcome
{
    public function __construct(
        Position $position,
        private readonly RealizedGainBasis $realizedGainBasis,
    ) {
        parent::__construct(
            $position,
        );
    }

    public function getRealizedGainOutcome(): RealizedGainOutcome
    {
        return NewRealizedGainCreated::create($this->realizedGainBasis);
    }
}
