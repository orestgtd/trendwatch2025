<?php

declare(strict_types=1);

namespace App\Foundation;

/**
 * @template-covariant T
 */
final class Maybe
{
    private function __construct(
        private bool $hasValue,
        private mixed $value = null,
    ) {}

    /**
     * @template U
     * @param U $value
     * @return Maybe<U>
     */
    public static function some(mixed $value): self
    {
        return new self(true, $value);
    }

    /** @return Maybe<never> */
    public static function none(): self
    {
        return new self(false);
    }

    /**
     * Match: fold the Maybe into one of two values.
     *
     * @template R
     * @param callable(T):R $onSome
     * @param callable():R $onNone
     * @return R
     */
    public function match(callable $onSome, callable $onNone): mixed
    {
        return $this->hasValue
            ? $onSome($this->value)
            : $onNone();
    }

    /**
     * @param callable(T): mixed $fn
     * @return self<T>
     */
    public function tap(callable $fn): self
    {
        if ($this->hasValue) {
            $fn($this->value);
        }

        return $this;
    }
}
