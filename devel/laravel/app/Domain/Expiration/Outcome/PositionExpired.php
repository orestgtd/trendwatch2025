<?php

declare(strict_types=1);

namespace App\Domain\Expiration\Outcome;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Position\Model\ExpiredPosition,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\Outcome\NewRealizedGainCreated,
};

final class PositionExpired
{
    private function __construct(
        private readonly ExpiredPosition $expiredPosition,
        private readonly RealizedGainBasis $realizedGainBasis,
    ) {}

    public static function create(
        ExpiredPosition $expiredPosition,
        RealizedGainBasis $realizedGainBasis,
    ): self {
        return new self($expiredPosition, $realizedGainBasis);
    }

    public function getExpiredPosition(): ExpiredPosition
    {
        return $this->expiredPosition;
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->expiredPosition->getSecurityNumber();
    }

    public function getRealizedGainOutcome(): NewRealizedGainCreated
    {
        return NewRealizedGainCreated::create($this->realizedGainBasis);
    }
}
