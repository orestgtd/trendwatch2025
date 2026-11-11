<?php

declare(strict_types=1);

namespace App\Domain\Kernel\Identifiers;

use App\Domain\Support\{
    ValueObjects\Abstract\AbstractStringValueObject,
};

use App\Foundation\Result;

final class SecurityNumber extends AbstractStringValueObject
{
    /** @return Result<self> */
    public static function tryFrom(string $value): Result
    {
        return parent::tryKind('SecurityNumber', $value);
    }
}
