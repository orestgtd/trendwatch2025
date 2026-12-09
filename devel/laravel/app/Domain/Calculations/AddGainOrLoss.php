<?php

declare(strict_types=1);

namespace App\Domain\Calculations;

use App\Domain\{
    RealizedGain\ValueObjects\GainOrLossAmount,
    Services\DomainServices,
};

class AddGainOrLoss
{
    public static function calculate(GainOrLossAmount $gainOrLoss1, GainOrLossAmount $gainOrLoss2): GainOrLossAmount
    {
        $total = DomainServices::moneyCalculator()->add($gainOrLoss1, $gainOrLoss2);

        return GainOrLossAmount::create(
            $total->getAmount(),
            $total->getCurrency()
        );
    }
}
