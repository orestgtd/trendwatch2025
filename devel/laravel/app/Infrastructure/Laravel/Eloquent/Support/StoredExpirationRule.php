<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Support;

use App\Application\Contracts\Exceptions\CorruptRecord;

use App\Domain\{
    Kernel\Values\ExpirationDate,
    Kernel\Values\UnitType,
    Security\Expiration\ExpirationRule,
};

use App\Foundation\Maybe;

final class StoredExpirationRule
{
    /** @param Maybe<ExpirationDate> $storedDate */
    public static function from(UnitType $unitType, Maybe $storedDate, string $context): ExpirationRule
    {
        return ExpirationRule::tryFor($unitType, $storedDate)->match(
            onSuccess: fn (ExpirationRule $rule) => $rule,
            onFailure: fn (?string $error) => throw new CorruptRecord("{$context}: {$error}"),
        );
    }
}
