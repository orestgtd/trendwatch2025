<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Events;

use App\Domain\RealizedGain\Model\RealizedGainBasis;

final class RealizedGainCreated
{
    public function __construct(
        public readonly RealizedGainBasis $basis,
    ) {}
}