<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\ValueObjects;

use App\Domain\{
    Calculations\RealizedProceeds,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Kernel\Money\AbstractMoney,
    Services\DomainServices,
};

final class RemainingProceedsAmount extends AbstractMoney
{
    public function afterOpening(ProceedsAmount $tradeProceeds): self
    {
        $remainingAfterSale = DomainServices::moneyCalculator()->add($this, $tradeProceeds);

        return self::create(
            $remainingAfterSale->getAmount(),
            $remainingAfterSale->getCurrency()
        );
    }

    public function afterClosing(TradeQuantity $tradeQuantity, BaseQuantity $baseQuantity): self
    {
        $realizedProceeds = RealizedProceeds::calculate(
            $this,
            $tradeQuantity,
            $baseQuantity
        );

        $remainingAfterClose = DomainServices::moneyCalculator()->subtract($this, $realizedProceeds);

        return self::create(
            $remainingAfterClose->getAmount(),
            $remainingAfterClose->getCurrency()
        );
    }
}
