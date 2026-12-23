<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model;

use App\Domain\Confirmation\{
    Model\Confirmation,
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Money\Money,
    SecurityInfo\SecurityInfo,
    SecurityInfo\SecuritySnapshot,
    Values\ExpirationDate,
    Values\PositionType,
    Values\UnitType,
};

use App\Domain\Position\{
    Active\Model\Basis\PositionBasis,
    Active\Outcome\ConvertedHolding,
    Active\Outcome\PositionOutcome,
    Active\Outcome\NewPositionCreated,
    Active\ValueObjects\ActivePositionQuantity,
    Active\ValueObjects\BaseQuantity,
    Active\ValueObjects\PositionQuantity,
    Assigned\Model\AssignedPosition,
    Retired\Model\RetiredPosition,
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

    public function getRemainingBasis(): Money
    {
        return $this->basis()->getRemainingBasis();
    }

    /** Delegate to securityInfo */

    public function getDescription(): Description { return $this->securityInfo->canonicalDescription; }
    public function getSecurityNumber(): SecurityNumber { return $this->securityInfo->securityNumber; }
    public function getSymbol(): Symbol { return $this->securityInfo->symbol; }
    public function getUnitType(): UnitType { return $this->securityInfo->unitType; }
    public function snapshot(): SecuritySnapshot { return $this->securityInfo->snapshot(); }

    public function isExpiredAsOf(Date $asOf): bool { return $this->securityInfo->isExpiredAsOf($asOf); }

    protected function __construct(
        private readonly SecurityInfo $securityInfo,
    ) {}

    /** Lifecycle management */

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

    /** @return Result<AssignedPosition> */
    abstract public function toAssigned(Confirmation $assignment): Result;

    public function toRetired(): RetiredPosition
    {
        return RetiredPosition::from($this->securityInfo);
    }

    /** @return Result<ConvertedHolding> */
    abstract public function toConverted(
        SecurityNumber $to,
        Description $toDescription,
        ActivePositionQuantity $toQuantity,
    ): Result;

    protected function convertedSecurityInfo(SecurityNumber $to, Description $toDescription): SecurityInfo
    {
        return SecurityInfo::from(
            $to,
            $this->securityInfo->symbol,
            $toDescription,
            $this->securityInfo->unitType,
            $this->securityInfo->expirationRule,
        );
    }

    /** pattern matching */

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
