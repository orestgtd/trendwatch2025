<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Casts;

use App\Domain\Kernel\Money\Money;

final class MoneyCast extends AbstractMoneyCast
{
    protected const VALUE_OBJECT_CLASS = Money::class;
}
