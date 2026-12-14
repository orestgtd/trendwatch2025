<?php

declare(strict_types=1);

namespace App\Domain\Position\Retired\Model;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\SecurityInfo\SecurityInfo,
    Position\Expirable\Record\ExpirablePositionRecord,
};

final class RetiredPosition
{
    private function __construct(
        private readonly SecurityInfo $securityInfo,
    ) {}

    public static function from(ExpirablePositionRecord $record): self
    {
        return new self(
            $record->securityInfo,
        );
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->securityInfo->securityNumber;
    }
}
