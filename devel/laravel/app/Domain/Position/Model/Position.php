<?php

namespace App\Domain\Position\Model;

use App\Domain\Confirmation\{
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
    ValueObjects\BaseQuantity,
    ValueObjects\PositionInfo,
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

use App\Foundation\Date;

abstract class Position
{
    abstract protected function basis(): PositionBasis;

    protected PositionInfo $positionInfo;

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

    /** Delegate to positionInfo */

    public function getDescription(): Description { return $this->positionInfo->getDescription(); }
    public function getExpirationDate(): ExpirationDate { return $this->positionInfo->getExpirationDate(); }
    public function getSecurityNumber(): SecurityNumber { return $this->positionInfo->getSecurityNumber(); }
    public function getSymbol(): Symbol { return $this->positionInfo->getSymbol(); }
    public function getPositionType(): PositionType { return $this->positionInfo->positionType; }
    public function getUnitType(): UnitType { return $this->positionInfo->getUnitType(); }
 
    public function isLong(): bool { return $this->positionInfo->isLong(); }
    public function isShort(): bool { return $this->positionInfo->isShort(); }
    public function isExpiredAsOf(Date $asOf): bool { return $this->positionInfo->isExpiredAsOf($asOf); }

    protected function __construct(
        SecurityInfo $securityInfo,
        PositionType $positionType,
        PositionQuantity $positionQuantity,
    ) {
         $this->positionInfo = PositionInfo::from(
            $securityInfo,
            $positionType,
            $positionQuantity,
        );
     }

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

    /**
     * @template T
     * 
     * @param callable(LongPosition):T $onLong
     * @param callable(ShortPosition):T $onShort
     *
     * @return T
     */
    public function matchPositionType(callable $onLong, callable $onShort)
    {
        return $this->getPositionType()->delegate(
            $onLong,
            $onShort,
            $this
        );
    }

    // abstract public function markClosed(): void;
    // abstract public function isClosed(): bool;
}
