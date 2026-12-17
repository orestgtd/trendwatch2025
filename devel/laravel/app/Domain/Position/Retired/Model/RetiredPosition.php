<?php

declare(strict_types=1);

namespace App\Domain\Position\Retired\Model;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\SecurityInfo\SecurityInfo,
};

final class RetiredPosition
{
    private function __construct(
        private readonly SecurityInfo $securityInfo,
    ) {}

    public static function from(SecurityInfo $securityInfo): self
    {
        return new self($securityInfo);
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->securityInfo->securityNumber;
    }
}
