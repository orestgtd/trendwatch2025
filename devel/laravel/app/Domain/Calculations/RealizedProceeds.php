<?php

declare(strict_types=1);

namespace App\Domain\Calculations;

use App\Domain\{
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\ValueObjects\BaseQuantity,
    Position\ValueObjects\RemainingProceedsAmount,
    Services\DomainServices,
};

class RealizedProceeds
{
    public static function calculate(
        RemainingProceedsAmount $remainingProceeds,
        TradeQuantity $tradeQuantity,
        BaseQuantity $baseQuantity,
    ): ProceedsAmount {
        $calculator = DomainServices::moneyCalculator();

        $realizedProceeds = $calculator->divide(
            $calculator->multiply($remainingProceeds, $tradeQuantity->value()),
            $baseQuantity->value(),
        );

        return ProceedsAmount::create(
            $realizedProceeds->getAmount(),
            $realizedProceeds->getCurrency()
        );
    }
}
