<?php

declare(strict_types=1);

namespace App\Domain\RealizedGain\Model;

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    SecurityInfo\SecuritySnapshot,
    Values\PositionType,
    Values\RealizationDate,
    Values\UnitType,
};

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\ValueObjects\BaseQuantity,
    RealizedGain\ValueObjects\RealizationSource,
    Security\ValueObjects\Description,
};

final class RealizedGainBasis
{
    private function __construct(
        private readonly SecuritySnapshot $securitySnapshot,
        private readonly RealizationDate $realizationDate,
        private readonly PositionType $positionType,
        private readonly RealizationSource $realizationSource,
        private readonly BaseQuantity $baseQuantity,
        private readonly TradeQuantity $tradeQuantity,
        private readonly UnitType $unitType,
        private readonly CostAmount $cost,
        private readonly ProceedsAmount $proceeds,
    ) {
    }

    public static function create(
        SecuritySnapshot $securitySnapshot,
        RealizationDate $realizationDate,
        PositionType $positionType,
        RealizationSource $realizationSource,
        BaseQuantity $baseQuantity,
        TradeQuantity $tradeQuantity,
        UnitType $unitType,
        CostAmount $cost,
        ProceedsAmount $proceeds,
    ): self {
        return new self(
            $securitySnapshot,
            $realizationDate,
            $positionType,
            $realizationSource,
            $baseQuantity,
            $tradeQuantity,
            $unitType,
            $cost,
            $proceeds,
        );
    }

    public function getSecurityNumber(): SecurityNumber { return $this->securitySnapshot->securityNumber; }
    public function getSymbol(): Symbol { return $this->securitySnapshot->symbol; }
    public function getDescription(): Description { return $this->securitySnapshot->description; }
    public function getRealizationDate(): RealizationDate { return $this->realizationDate; }
    public function getPositionType(): PositionType { return $this->positionType; }
    public function getRealizationSource(): RealizationSource { return $this->realizationSource; }
    public function getBaseQuantity(): BaseQuantity { return $this->baseQuantity; }
    public function getTradeQuantity(): TradeQuantity { return $this->tradeQuantity; }
    public function getUnitType(): UnitType { return $this->unitType; }
    public function getCost(): CostAmount { return $this->cost; }
    public function getProceeds(): ProceedsAmount { return $this->proceeds; }
}
