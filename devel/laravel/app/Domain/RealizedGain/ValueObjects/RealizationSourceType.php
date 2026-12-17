<?php

declare(strict_types=1);

namespace App\Domain\RealizedGain\ValueObjects;

use App\Domain\Support\{
    ValueObjects\Abstract\AbstractStringValueObject,
};

use App\Foundation\Result;

final class RealizationSourceType extends AbstractStringValueObject
{
    public const ASSIGNMENT = 'ASSIGNMENT';
    public const EXPIRATION = 'EXPIRATION';
    public const TRADE = 'TRADE';

    public static function tryFrom(string $value): Result
    {
        $allowed = [self::ASSIGNMENT, self::EXPIRATION, self::TRADE];

        return (!in_array($value, $allowed, true))
            ? Result::failure("Invalid RealizationSourceType: $value")
            : Result::success(new self($value));
    }

    public static function assignment(): self
    {
        return new self(self::ASSIGNMENT);
    }

    public static function expiration(): self
    {
        return new self(self::EXPIRATION);
    }

    public static function trade(): self
    {
        return new self(self::TRADE);
    }
}
