<?php

declare(strict_types=1);

namespace App\Domain\Kernel\Money;

use App\Domain\Support\{
    ValueObjects\Abstract\AbstractStringValueObject,
};

use App\Foundation\Result;

final class Currency extends AbstractStringValueObject
{
    /** @return Result<self> */
    public static function tryFrom(string $value): Result
    {
        return parent::tryKind('Currency', $value);
    }

    public static function default(): self
    {
        return parent::fromString('USD');
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
