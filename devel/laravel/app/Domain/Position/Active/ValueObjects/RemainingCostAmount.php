<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\ValueObjects;

use App\Domain\{
    Calculations\RealizedCost,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Kernel\Money\AbstractMoney,
    Services\DomainServices,
};

final class RemainingCostAmount extends AbstractMoney
{
    public function afterOpening(CostAmount $tradeCost): self
    {
        $remainingAfterPurchase = DomainServices::moneyCalculator()->add($this, $tradeCost);

        return self::create(
            $remainingAfterPurchase->getAmount(),
            $remainingAfterPurchase->getCurrency()
        );
    }

    public function afterClosing(TradeQuantity $tradeQuantity, BaseQuantity $baseQuantity): self
    {
        $realizedCost = RealizedCost::calculate(
            $this,
            $tradeQuantity,
            $baseQuantity
        );

        $remainingAfterClose = DomainServices::moneyCalculator()->subtract($this, $realizedCost);

        return self::create(
            $remainingAfterClose->getAmount(),
            $remainingAfterClose->getCurrency()
        );
    }
}
