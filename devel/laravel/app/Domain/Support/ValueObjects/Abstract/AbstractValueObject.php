<?php

declare(strict_types=1);

namespace App\Domain\Support\ValueObjects\Abstract;

abstract class AbstractValueObject
{
    protected function __construct(
        protected readonly mixed $value
    ) {}

    public function value(): mixed
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
