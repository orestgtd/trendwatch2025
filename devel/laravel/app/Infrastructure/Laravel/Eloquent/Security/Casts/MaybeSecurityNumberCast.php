<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Casts;

use App\Application\Contracts\Exceptions\CorruptRecord;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
};

use App\Foundation\Maybe;

/** @implements CastsAttributes<Maybe<SecurityNumber>, Maybe<SecurityNumber>> */
final class MaybeSecurityNumberCast implements CastsAttributes
{
    /** @return Maybe<SecurityNumber> */
    public function get($model, string $key, $value, array $attributes): Maybe
    {
        if (is_null($value)) {
            return Maybe::none();
        }

        return Maybe::some(
            SecurityNumber::tryFrom($value)->match(
                onSuccess: fn (SecurityNumber $securityNumber) => $securityNumber,
                onFailure: fn (string $error) => throw new CorruptRecord(
                    "Stored {$key} for trade {$attributes['trade_number']}: {$error}"
                )
            )
        );
    }

    /** @param Maybe<SecurityNumber> $value */
    public function set($model, string $key, $value, array $attributes): ?string
    {
        return $value->match(
            onSome: fn (SecurityNumber $securityNumber) => (string) $securityNumber,
            onNone: fn () => null,
        );
    }
}
