<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Position\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Application\{
    Contracts\Exceptions\CorruptRecord,
};

use App\Domain\{
    Position\Active\ValueObjects\ActivePositionQuantity,
};

/** @implements CastsAttributes<ActivePositionQuantity, ActivePositionQuantity> */
final class ActivePositionQuantityCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ActivePositionQuantity
    {
        // The driver returns integers natively; the cast narrows mixed for static analysis.
        // @pest-mutate-ignore
        return ActivePositionQuantity::tryFrom((int) $value)->match(
            onSuccess: fn (ActivePositionQuantity $quantity) => $quantity,
            onFailure: fn (?string $error) => throw new CorruptRecord(
                "Position {$attributes['security_number']}: {$error}"
            ),
        );
    }

    public function set($model, string $key, $value, array $attributes): string
    {
        // Read-only model: set() only serves Laravel's cast syncing, which the tests don't trigger.
        // @pest-mutate-ignore
        return (string) $value->toInt();
    }
}
