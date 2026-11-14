<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use App\Domain\Kernel\Money\{
    Currency,
    Monetary,
    MoneyAmount,
};

/** @implements CastsAttributes<?Monetary, array<string, mixed>> */
abstract class AbstractMoneyCast implements CastsAttributes
{
    /**
     * Fully-qualified class name of the Money-based Value Object.
     * Each concrete cast must define this constant.
     * e.g.     protected const VALUE_OBJECT_CLASS = UnitPrice::class;
     */
    // @pest-mutate-ignore
    protected const VALUE_OBJECT_CLASS = '';

    public function get($model, string $key, $value, array $attributes): ?Monetary
    {
        $class = static::VALUE_OBJECT_CLASS;

        $amountKey   = $key . '_amount';
        $currencyKey = $key . '_currency';

        // Defensive: every money field is required on input, so null columns aren't expected.
        // @pest-mutate-ignore
        if (! isset($attributes[$amountKey], $attributes[$currencyKey])) {
            return null;
        }

        return $class::create(
            MoneyAmount::fromString($attributes[$amountKey]),
            Currency::fromString($attributes[$currencyKey])
        );
    }

    /** @return array<string, mixed> */
    public function set($model, string $key, $value, array $attributes): array
    {

        $class = static::VALUE_OBJECT_CLASS;

        $amountKey   = $key . '_amount';
        $currencyKey = $key . '_currency';

        // Defensive: every money field is required on input, so null values aren't expected.
        // @pest-mutate-ignore
        if (! $value instanceof $class) {
            return [
                $amountKey   => null,
                $currencyKey => null,
            ];
        }

        /** @var Monetary $value */
        return [
            $amountKey   => $value->getAmount(),
            $currencyKey => $value->getCurrency(),
        ];
    }
}
