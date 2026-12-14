<?php

declare(strict_types=1);

namespace App\Domain\RealizedGain\Record;

use App\Domain\Confirmation\{
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
    ValueObjects\TradeQuantity,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Values\PositionType,
    Values\RealizationDate,
    Values\UnitType,
};

use App\Domain\{
    Position\Active\ValueObjects\BaseQuantity,
    RealizedGain\ValueObjects\RealizationSource,
    Security\ValueObjects\Description,
};

final class RealizedGainBasisRecord
{
    public function __construct(
        public readonly SecurityNumber $securityNumber,
        public readonly Symbol $symbol,
        public readonly Description $description,
        public readonly RealizationDate $realizationDate,
        public readonly PositionType $positionType,
        public readonly RealizationSource $realizationSource,
        public readonly BaseQuantity $baseQuantity,
        public readonly TradeQuantity $tradeQuantity,
        public readonly UnitType $unitType,
        public readonly CostAmount $cost,
        public readonly ProceedsAmount $proceeds,
    ) {}
}
