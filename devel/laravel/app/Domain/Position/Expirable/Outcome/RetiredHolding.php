<?php

declare(strict_types=1);

namespace App\Domain\Position\Expirable\Outcome;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Position\Retired\Model\RetiredPosition,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\Outcome\NewRealizedGainCreated,
};

final class RetiredHolding
{
    private function __construct(
        private readonly RetiredPosition $retiredPosition,
        private readonly RealizedGainBasis $realizedGainBasis,
    ) {}

    public static function create(
        RetiredPosition $retiredPosition,
        RealizedGainBasis $realizedGainBasis,
    ): self {
        return new self($retiredPosition, $realizedGainBasis);
    }

    public function getRetiredPosition(): RetiredPosition
    {
        return $this->retiredPosition;
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->retiredPosition->getSecurityNumber();
    }

    public function getRealizedGainOutcome(): NewRealizedGainCreated
    {
        return NewRealizedGainCreated::create($this->realizedGainBasis);
    }
}
