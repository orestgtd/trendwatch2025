<?php

declare(strict_types=1);

namespace App\Domain\Outcome;

interface Outcome
{
    public function kind(): OutcomeKind;
}
