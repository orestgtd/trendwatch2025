<?php

declare(strict_types=1);

namespace App\Domain\Support\ValueObjects\Abstract;

use App\Foundation\Result;

abstract class AbstractIntValueObject extends AbstractValueObject
{
    /** @return Result<static> */
    abstract public static function tryFrom(int $value): Result;

    final protected function __construct(int $value)
    {
        parent::__construct($value);
    }

    public static function fromInt(int $value): static
    {
        return new static($value);
    }

    /** @return Result<static> */
    protected static function tryFromPositive(int $value, string $kind): Result
    {
        return $value > 0
            ? Result::success(new static($value))
            : Result::failure("{$kind} must be greater than zero.");
    }

    public function toInt(): int
    {
        return $this->value;
    }

    public static function zero(): static
    {
        return new static(0);
    }
}
