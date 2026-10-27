<?php

namespace App\Domain\Position\Model;

use App\Domain\Confirmation\{
    Model\Confirmation,
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
};

use App\Domain\Expiration\{
    Outcome\ExpirationOutcome,
    Outcome\PositionExpired,
    Outcome\PositionNotExpired,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Values\ExpirationDate,
    Values\PositionType,
    Values\RealizationDate,
    Values\UnitType,
};

use App\Domain\Position\{
    Model\Basis\PositionBasis,
    Outcome\PositionOutcome,
    ValueObjects\BaseQuantity,
    ValueObjects\PositionQuantity,
};

use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    ValueObjects\RealizationSource,
};

use App\Domain\Security\{
    ValueObjects\Description,
    ValueObjects\SecurityInfo,
};

use App\Foundation\{
    Date,
    Result,
};

abstract class Position
{
    /** @return Result<PositionOutcome> */
    abstract public function buyToIncrease(Confirmation $confirmation): Result;

    /** @return Result<PositionOutcome> */
    abstract public function buyToDecrease(Confirmation $confirmation): Result;

    /** @return Result<PositionOutcome> */
    abstract public function sellToIncrease(Confirmation $confirmation): Result;

    /** @return Result<PositionOutcome> */
    abstract public function sellToDecrease(Confirmation $confirmation): Result;

    abstract public function getPositionType(): PositionType;

    abstract protected function basis(): PositionBasis;

    /** Delegate to basis */

    public function getBaseQuantity(): BaseQuantity
    {
        return $this->basis()->getQuantity();
    }

    public function getPositionQuantity(): PositionQuantity
    {
        return PositionQuantity::fromBaseQuantity(
            $this->basis()->getQuantity()
        );
    }

    public function getTotalCost(): CostAmount
    {
        return $this->basis()->getTotalCost();
    }

    public function getTotalProceeds(): ProceedsAmount
    {
        return $this->basis()->getTotalProceeds();
    }

    /** Delegate to securityInfo */
    public function getDescription(): Description { return $this->securityInfo->canonicalDescription; }
    public function getExpirationDate(): ExpirationDate { return $this->securityInfo->getExpirationDate(); }
    public function getSecurityNumber(): SecurityNumber { return $this->securityInfo->securityNumber; }
    public function getSymbol(): Symbol { return $this->securityInfo->symbol; }
    public function getUnitType(): UnitType { return $this->securityInfo->unitType; }

    public function isLong(): bool { return $this->getPositionType()->isLong(); }
    public function isShort(): bool { return $this->getPositionType()->isShort(); }
    public function isExpiredAsOf(Date $asOf): bool { return $this->securityInfo->isExpiredAsOf($asOf); }

    protected function __construct(
        private readonly SecurityInfo $securityInfo,
    ) {}

    public function expire(Date $asOf): ExpirationOutcome
    {
        if (! $this->isExpiredAsOf($asOf))
        {
            return PositionNotExpired::create($this);
        }

        $realizedGainBasis = RealizedGainBasis::create(
            $this->getSecurityNumber(),
            RealizationDate::fromExpirationDate(
                $this->getExpirationDate()
            ),
            $this->getPositionType(),
            RealizationSource::expiration($this->getExpirationDate()),
            $this->getBaseQuantity(),
            $this->getPositionQuantity()->toTradeQuantity(),
            $this->getUnitType(),
            $this->getTotalCost(),
            $this->getTotalProceeds()
        );

        $this->basis()->expire();

        return PositionExpired::create($this, $realizedGainBasis);
    }

    // abstract public function markClosed(): void;
    // abstract public function isClosed(): bool;
}
