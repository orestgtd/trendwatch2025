<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Outcome;

use App\Domain\{
    Outcome\OutcomeKind,
    Position\Active\Model\Position,
    Outcome\AbstractOutcome,
};

abstract class AbstractPositionOutcome
extends AbstractOutcome
implements PositionOutcome
{
    protected readonly Position $position;

    protected function __construct(
        Position $position,
    ) {
        $this->position = $position;
    }

    public function kind(): OutcomeKind
    {
        return OutcomeKind::POSITION;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }
}
