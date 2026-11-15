<?php

declare(strict_types=1);

namespace Tests\Support\Fixtures;

use App\Domain\{
    Support\ValueObjects\Abstract\AbstractStringValueObject,
};

use App\Foundation\Result;

final class ProbeStringValue extends AbstractStringValueObject
{
    public static function tryFrom(string $value): Result
    {
        return static::tryKind('Probe', $value);
    }
}
