<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Position\Casts;

use App\Domain\Kernel\{
    Values\PositionType,
};

use App\Infrastructure\{
    Laravel\Eloquent\Casts\AbstractValueObjectCast,
};

final class PositionTypeCast extends AbstractValueObjectCast
{
    protected const VALUE_OBJECT_CLASS = PositionType::class;
}
