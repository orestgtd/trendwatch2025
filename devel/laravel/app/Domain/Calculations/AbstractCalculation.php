<?php

declare(strict_types=1);

namespace App\Domain\Calculations;

use App\Domain\{
    Kernel\Money\MoneyCalculator,
    Services\DomainServices,
};

abstract class AbstractCalculation
{
    protected static function calculator(): MoneyCalculator
    {
        return DomainServices::moneyCalculator();
    }
}
