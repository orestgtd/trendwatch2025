<?php

declare(strict_types=1);

namespace App\Domain\Position\Model;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\SecurityInfo\SecurityInfo,
    Position\Record\ExpirablePositionRecord,
};

final class ExpiredPosition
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
