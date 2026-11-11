<?php

declare(strict_types=1);

namespace App\Domain\RealizedGain\Outcome;

use App\Domain\{
    Outcome\AbstractOutcome,
    Outcome\OutcomeKind,
    RealizedGain\Model\RealizedGainBasis,
};

abstract class AbstractRealizedGainOutcome
extends AbstractOutcome
implements RealizedGainOutcome
{
    public function kind(): OutcomeKind
    {
        return OutcomeKind::REALIZED_GAIN;
    }

    abstract public function getRealizedGainBasis(): ?RealizedGainBasis;
}