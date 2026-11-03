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
    SecurityInfo\SecurityInfo,
    Values\ExpirationDate,
    Values\PositionType,
    Values\RealizationDate,
    Values\UnitType,
};

use App\Domain\Position\{
    Model\Basis\PositionBasis,
    Outcome\PositionOutcome,
    Outcome\NewPositionCreated,
    ValueObjects\BaseQuantity,
    ValueObjects\PositionQuantity,
};

use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    ValueObjects\RealizationSource,
};

use App\Domain\Security\{
    ValueObjects\Description,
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
    public function getSecurityNumber(): SecurityNumber { return $this->securityInfo->securityNumber; }
    public function getSymbol(): Symbol { return $this->securityInfo->symbol; }
    public function getUnitType(): UnitType { return $this->securityInfo->unitType; }

    public function isLong(): bool { return $this->getPositionType()->isLong(); }
    public function isShort(): bool { return $this->getPositionType()->isShort(); }
    public function isExpiredAsOf(Date $asOf): bool { return $this->securityInfo->isExpiredAsOf($asOf); }

    protected function __construct(
        private readonly SecurityInfo $securityInfo,
    ) {}

    /** @return Result<NewPositionCreated> */
    public static function open(Confirmation $confirmation): Result
    {
        return Result::success(new NewPositionCreated(
            $confirmation->matchTradeAction(
                onBuy: fn (Confirmation $c) => LongPosition::createFrom($c),
                onSell: fn (Confirmation $c) => ShortPosition::createFrom($c),
            )
        ));
    }

    /** @return Result<PositionOutcome> */
    public function apply(Confirmation $confirmation): Result
    {
        return $confirmation->matchOrderAction(
            onBuyToOpen: fn (Confirmation $c) => $this->buyToIncrease($c),
            onBuyToClose: fn (Confirmation $c) => $this->buyToDecrease($c),
            onSellToOpen: fn (Confirmation $c) => $this->sellToIncrease($c),
            onSellToClose: fn (Confirmation $c) => $this->sellToDecrease($c),
        );
    }

    public function expire(Date $asOf): ExpirationOutcome
    {
        return $this->matchExpiration(
            onExpiresOn: fn (ExpirationDate $date) => $date->isExpiredAsOf($asOf)
                ? $this->expireOn($date)
                : PositionNotExpired::create($this),
            onNeverExpires: fn () => PositionNotExpired::create($this),
        );
    }

    private function expireOn(ExpirationDate $date): PositionExpired
    {
        $realizedGainBasis = RealizedGainBasis::create(
            $this->getSecurityNumber(),
            RealizationDate::fromExpirationDate($date),
            $this->getPositionType(),
            RealizationSource::expiration($date),
            $this->getBaseQuantity(),
            $this->getPositionQuantity()->toTradeQuantity(),
            $this->getUnitType(),
            $this->getTotalCost(),
            $this->getTotalProceeds()
        );

        $this->expireBasis();

        return PositionExpired::create($this, $realizedGainBasis);
    }

    private function expireBasis(): void
    {
        $this->basis()->expire();
    }

    /**
     * @template T
     * @param callable(ExpirationDate): T $onExpiresOn
     * @param callable(): T $onNeverExpires
     * @return T
     */
    public function matchExpiration(callable $onExpiresOn, callable $onNeverExpires): mixed
    {
        return $this->securityInfo->matchExpiration($onExpiresOn, $onNeverExpires);
    }

    // abstract public function markClosed(): void;
    // abstract public function isClosed(): bool;
}
