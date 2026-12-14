<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\ValueObjects;

use App\Domain\{
    Support\ValueObjects\Abstract\AbstractIntValueObject,
};

use App\Foundation\Result;

final class ActivePositionQuantity extends AbstractIntValueObject
{
    /** @return Result<self> */
    public static function tryFrom(int $value): Result
    {
        return self::tryFromPositive($value, 'ActivePositionQuantity');
    }

    public function toPositionQuantity(): PositionQuantity
    {
        return PositionQuantity::fromInt($this->value);
    }
}
