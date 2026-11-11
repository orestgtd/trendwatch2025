<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\ValueObjects;

use App\Domain\Support\{
    ValueObjects\Abstract\AbstractStringValueObject,
};

use App\Foundation\Result;

final class TradeAction extends AbstractStringValueObject
{
    public const BUY = 'BUY';
    public const SELL = 'SELL';

    /** @return Result<self> */
    public static function tryFrom(string $value): Result
    {
        $allowed = [self::BUY, self::SELL];

        return (!in_array($value, $allowed, true))
            ? Result::failure("Invalid TradeAction: $value")
            : Result::success(new self($value));
    }

    public static function buy(): self
    {
        return new self(self::BUY);
    }

    public static function sell(): self
    {
        return new self(self::SELL);
    }
}
