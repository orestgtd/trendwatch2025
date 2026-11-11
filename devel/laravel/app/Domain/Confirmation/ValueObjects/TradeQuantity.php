<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\ValueObjects;

use App\Domain\Support\{
    ValueObjects\Abstract\AbstractIntValueObject,
};

use App\Foundation\Result;

final class TradeQuantity extends AbstractIntValueObject
{
    /** @return Result<self> */
    public static function tryFrom(int $value): Result
    {
        return self::tryFromPositive($value, 'TradeQuantity');
    }
}
