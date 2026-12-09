<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

/** @implements CastsAttributes<object, mixed> */
abstract class AbstractValueObjectCast implements CastsAttributes
{
    /**
     * Fully-qualified class name of the Value Object.
     * Each concrete cast must define this constant.
     * e.g.     protected const VALUE_OBJECT_CLASS = TradeAction::class;
     */
    // @pest-mutate-ignore
    protected const VALUE_OBJECT_CLASS = '';

    public function get($model, string $key, $value, array $attributes): object
    {
        $class = static::VALUE_OBJECT_CLASS;

        if (!method_exists($class, 'fromString')) {
            throw new \LogicException("Class $class must have a fromString method.");
        }

        return $class::fromString($value);
    }

    public function set($model, string $key, $value, array $attributes): mixed
    {
        // @pest-mutate-ignore
        return match (true) {
            $this->isStringableValueObject($value) => (string) $value,
            default => $value,
        };
    }

    /** @phpstan-assert-if-true \Stringable $value */
    private function isStringableValueObject(mixed $value): bool
    {
        $class = static::VALUE_OBJECT_CLASS;

        // @pest-mutate-ignore
        return $value instanceof $class && $value instanceof \Stringable;
    }
}
