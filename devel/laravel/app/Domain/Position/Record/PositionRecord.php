<?php

declare(strict_types=1);

namespace App\Domain\Position\Record;

use App\Domain\Confirmation\{
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
};

use App\Domain\Kernel\{
    Money\Money,
    SecurityInfo\SecurityInfo,
    Values\PositionType,
};

use App\Domain\Position\{
    ValueObjects\PositionQuantity,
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
