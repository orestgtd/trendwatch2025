<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\ValueObjects;

use App\Domain\Kernel\Money\{
    AbstractMoney,
};

final class CostAmount extends AbstractMoney {}
