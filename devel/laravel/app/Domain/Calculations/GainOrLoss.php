<?php

declare(strict_types=1);

namespace App\Domain\Calculations;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    RealizedGain\ValueObjects\GainOrLossAmount,
    Services\DomainServices,
};

class GainOrLoss
{
    public static function calculate(ProceedsAmount $proceeds, CostAmount $cost): GainOrLossAmount
    {
        $gainOrLoss = DomainServices::moneyCalculator()->subtract($proceeds, $cost);

        return GainOrLossAmount::create(
            $gainOrLoss->getAmount(),
            $gainOrLoss->getCurrency()
        );
    }
}
