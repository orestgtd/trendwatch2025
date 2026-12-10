<?php

declare(strict_types=1);

namespace App\Domain\Kernel\SecurityInfo;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\Identifiers\Symbol,
    Security\ValueObjects\Description,
};

final class SecuritySnapshot
{
    private function __construct(
        public readonly SecurityNumber $securityNumber,
        public readonly Symbol $symbol,
        public readonly Description $description,
    ) {}

    public static function from(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $description,
    ): self {
        return new self($securityNumber, $symbol, $description);
    }
}
