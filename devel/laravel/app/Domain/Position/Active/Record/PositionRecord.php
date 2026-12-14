<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Record;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Money\Money,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\PositionType,
    Position\Active\ValueObjects\PositionQuantity,
};

final class PositionRecord
{
    public function __construct(
        public readonly SecurityInfo $securityInfo,
        public readonly PositionType $positionType,
        public readonly PositionQuantity $positionQuantity,
        public readonly CostAmount $totalCost,
        public readonly ProceedsAmount $totalProceeds,
        public readonly Money $remainingBasis,
    ) {}
}
