<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Casts;

use App\Application\Contracts\Exceptions\CorruptRecord;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Domain\{
    Kernel\Values\ExpirationDate,
};

use App\Foundation\Maybe;

/** @implements CastsAttributes<Maybe<ExpirationDate>, Maybe<ExpirationDate>> */
final class MaybeExpirationDateCast implements CastsAttributes
{
    /** @return Maybe<ExpirationDate> */
    public function get($model, string $key, $value, array $attributes): Maybe
    {
        if (is_null($value) || $value === '') {
            return Maybe::none();
        }

        return Maybe::some(
            ExpirationDate::tryFrom($value)->match(
                onSuccess: fn (ExpirationDate $expirationDate) => $expirationDate,
                onFailure: fn (string $error) => throw new CorruptRecord(
                    "Stored {$key} for security {$attributes['security_number']}: {$error}"
                )
            )
        );
    }

    /** @param Maybe<ExpirationDate> $value */
    public function set($model, string $key, $value, array $attributes): ?string
    {
        return $value->match(
            onSome: fn (ExpirationDate $date) => (string) $date,
            onNone: fn () => null,
        );
    }
}
