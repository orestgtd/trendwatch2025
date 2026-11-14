<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Application\{
    Contracts\Exceptions\CorruptRecord,
};

use App\Domain\{
    Kernel\Values\ExpirationDate,
};

/** @implements CastsAttributes<ExpirationDate, string> */
final class ExpirationDateCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ExpirationDate
    {
        // The driver returns dates as strings; the cast narrows mixed for static analysis.
        // @pest-mutate-ignore
        return ExpirationDate::tryFrom((string) $value)->match(
            onSuccess: fn (ExpirationDate $date) => $date,
            onFailure: fn (?string $error) => throw new CorruptRecord(
                "Stored {$key} for security {$attributes['security_number']}: {$error}"
            ),
        );
    }

    public function set($model, string $key, $value, array $attributes): string
    {
        return (string) $value;
    }
}
