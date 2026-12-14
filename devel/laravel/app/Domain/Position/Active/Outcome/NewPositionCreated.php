<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Outcome;
 
use App\Domain\{
    Position\Active\Model\Position,
    Position\Active\Outcome\AbstractPositionOutcome,
    RealizedGain\Outcome\NoRealizedGain,
};

final class NewPositionCreated extends AbstractPositionOutcome
{
    public function __construct(
        Position $position,
    ) {
        parent::__construct($position);
    }

    public function getRealizedGainOutcome(): NoRealizedGain
    {
        return NoRealizedGain::create();
    }
}
