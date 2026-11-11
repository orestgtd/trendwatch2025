<?php

declare(strict_types=1);

namespace App\Domain\Position\Record;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\ExpirationDate,
    Kernel\Values\PositionType,
    Position\ValueObjects\ActivePositionQuantity,
};

final class ExpirablePositionRecord
{
    public function __construct(
        public readonly SecurityInfo $securityInfo,
        public readonly ExpirationDate $expirationDate,
        public readonly PositionType $positionType,
        public readonly ActivePositionQuantity $positionQuantity,
        public readonly CostAmount $totalCost,
        public readonly ProceedsAmount $totalProceeds,
    ) {}
}
