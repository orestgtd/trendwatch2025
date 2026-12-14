<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\ValueObjects;

use App\Domain\{
    Position\Active\ValueObjects\PositionQuantity,
    Support\ValueObjects\Abstract\AbstractIntValueObject,
};

use App\Foundation\Result;

final class BaseQuantity extends AbstractIntValueObject
{
    /** @return Result<self> */
    public static function tryFrom(int $value): Result
    {
        return $value >= 0
            ? Result::success(new static($value))
            : Result::failure("BaseQuantity must not be negative.");
    }

    public static function fromPositionQuantity(PositionQuantity $positionQuantity): self
    {
        return self::fromInt($positionQuantity->toInt());
    }
}
