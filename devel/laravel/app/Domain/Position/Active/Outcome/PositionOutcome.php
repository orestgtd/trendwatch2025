<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Outcome;

use App\Domain\{
    Outcome\Outcome,
    Position\Active\Model\Position,
    RealizedGain\Outcome\RealizedGainOutcome,
};

interface PositionOutcome extends Outcome
{
    public function getPosition(): Position;
    public function getRealizedGainOutcome(): RealizedGainOutcome;
}
