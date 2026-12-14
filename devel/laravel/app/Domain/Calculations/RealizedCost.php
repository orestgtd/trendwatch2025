<?php

declare(strict_types=1);

namespace App\Domain\Calculations;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingCostAmount,
    Services\DomainServices,
};

class RealizedCost
{
    public static function calculate(
        RemainingCostAmount $remainingCost,
        TradeQuantity $tradeQuantity,
        BaseQuantity $baseQuantity,
    ): CostAmount {
        $calculator = DomainServices::moneyCalculator();

        $realizedCost = $calculator->divide(
            $calculator->multiply($remainingCost, $tradeQuantity->value()),
            $baseQuantity->value(),
        );

        return CostAmount::create(
            $realizedCost->getAmount(),
            $realizedCost->getCurrency()
        );
    }
}
