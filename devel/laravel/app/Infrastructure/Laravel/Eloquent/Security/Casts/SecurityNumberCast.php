<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Domain\Kernel\Identifiers\{
    SecurityNumber,
};

/** @implements CastsAttributes<SecurityNumber, string> */
final class SecurityNumberCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): SecurityNumber
    {
        return SecurityNumber::fromString($value);
    }

    public function set($model, string $key, $value, array $attributes): string
    {
        return (string) $value;
    }
}
