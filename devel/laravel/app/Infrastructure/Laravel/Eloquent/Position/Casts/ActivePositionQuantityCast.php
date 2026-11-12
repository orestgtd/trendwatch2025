<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Position\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Application\{
    Contracts\Exceptions\CorruptRecord,
};

use App\Domain\{
    Position\ValueObjects\ActivePositionQuantity,
};

/** @implements CastsAttributes<ActivePositionQuantity, ActivePositionQuantity> */
final class ActivePositionQuantityCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ActivePositionQuantity
    {
        return ActivePositionQuantity::tryFrom((int) $value)->match(
            onSuccess: fn (ActivePositionQuantity $quantity) => $quantity,
            onFailure: fn (?string $error) => throw new CorruptRecord(
                "Position {$attributes['security_number']}: {$error}"
            ),
        );
    }

    public function set($model, string $key, $value, array $attributes): string
    {
        return (string) $value->toInt();
    }
}
