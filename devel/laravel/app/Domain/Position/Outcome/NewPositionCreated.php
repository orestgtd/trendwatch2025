<?php

declare(strict_types=1);

namespace App\Domain\Position\Outcome;
 
use App\Domain\{
    Position\Model\Position,
    Position\Outcome\AbstractPositionOutcome,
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
