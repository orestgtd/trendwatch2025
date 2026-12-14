<?php

declare(strict_types=1);

namespace App\Domain\Position\Expirable\Record;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Money\Money,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\ExpirationDate,
    Kernel\Values\PositionType,
    Position\Active\Record\PositionRecord,
    Position\Active\ValueObjects\ActivePositionQuantity,
};

final class ExpirablePositionRecord
{
    public function __construct(
        public readonly SecurityInfo $securityInfo,
        public readonly ExpirationDate $expirationDate,
        public readonly PositionType $positionType,
        public readonly ActivePositionQuantity $activeQuantity,
        public readonly CostAmount $totalCost,
        public readonly ProceedsAmount $totalProceeds,
        public readonly Money $remainingBasis,
    ) {}

    public function toPositionRecord(): PositionRecord
    {
        return new PositionRecord(
            $this->securityInfo,
            $this->positionType,
            $this->activeQuantity->toPositionQuantity(),
            $this->totalCost,
            $this->totalProceeds,
            $this->remainingBasis,
        );
    }

    public function getSecurityNumber(): SecurityNumber { return $this->securityInfo->securityNumber; }
}
