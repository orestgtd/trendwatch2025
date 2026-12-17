<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\RealizedGain\Casts;

use App\Domain\Kernel\{
    Identifiers\TradeNumber,
    Values\ExpirationDate,
};

use App\Domain\RealizedGain\{
    ValueObjects\RealizationSource,
    ValueObjects\RealizationSourceType,
};

use App\Foundation\{
    Date,
};

use Illuminate\{
    Contracts\Database\Eloquent\CastsAttributes,
    Database\Eloquent\Model,
};

/** @implements CastsAttributes<RealizationSource, RealizationSource> */
final class RealizationSourceCast implements CastsAttributes
{
    /**
     * Fully-qualified class name of the Money-based Value Object.
     * Each concrete cast must define this constant.
     * e.g.     protected const VALUE_OBJECT_CLASS = UnitPrice::class;
     */
    protected const VALUE_OBJECT_CLASS = RealizationSource::class;

    /**
     * @param  Model  $model
     * @param  string $key
     * @param  mixed  $value
     * @param  array<string, mixed> $attributes
     */
    // No feature reads back realized gains yet so ignore mutation testing
    // @pest-mutate-ignore
    public function get($model, string $key, $value, array $attributes): RealizationSource
    {
        // $class = static::VALUE_OBJECT_CLASS;

        $typeKey   = $key . '_type';
        $referenceKey = $key . '_reference';

        $type  = $attributes[$typeKey] ?? null;
        $reference = $attributes[$referenceKey] ?? null;


        if (! isset($attributes[$typeKey], $attributes[$referenceKey])) {
            throw new \LogicException('Realization source columns are missing or null.');
        }

        return match ($type) {

            RealizationSourceType::ASSIGNMENT =>
                RealizationSource::assignment(
                    TradeNumber::fromString($reference)
                ),

            RealizationSourceType::EXPIRATION =>
                RealizationSource::expiration(
                    ExpirationDate::from(
                        Date::fromString($reference)
                    )
                ),

            RealizationSourceType::TRADE =>
                RealizationSource::trade(
                    TradeNumber::fromString($reference)
                ),

            default =>
                throw new \LogicException("Unknown realization source type: {$type}"),
        };
    }

    /**
     * @param  Model  $model
     * @param  string $key
     * @param  RealizationSource $value
     * @param  array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    public function set($model, string $key, $value, array $attributes): array
    {
        return [
            $key . '_type'      => $value->getType(),
            $key . '_reference' => $value->getReference(),
        ];
    }
}
