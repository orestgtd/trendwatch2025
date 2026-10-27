<?php

namespace App\Domain\Position\Model;

use App\Domain\Confirmation\ValueObjects\{
    CostAmount,
    ProceedsAmount,
    TradeQuantity,
};

use App\Domain\Position\{
    Model\Position,
    Model\Basis\CostBase,
    ValueObjects\BaseQuantity,
    ValueObjects\PositionQuantity,
};

use App\Domain\Kernel\{
    Values\PositionType,
};
use App\Domain\Position\Record\PositionRecord;
use App\Domain\Security\{
    ValueObjects\SecurityInfo,
};

final class LongPosition extends Position
{
    private function __construct(
        SecurityInfo $securityInfo,
        private CostBase $costBase,
    ) {
        parent::__construct(
            $securityInfo,
            PositionType::long(),
            PositionQuantity::fromBaseQuantity($costBase->getQuantity()),
        );
    }

    public static function create(
        SecurityInfo $securityInfo,
        PositionQuantity $positionQuantity,
        CostAmount $totalCost,
    ): self {
        return new self(
            $securityInfo,
            CostBase::create(
                BaseQuantity::fromPositionQuantity($positionQuantity),
                $totalCost,
            ),
        );
    }

    public static function fromRecord(
        PositionRecord $record
    ): self {
        return new self(
            $record->securityInfo,
            CostBase::fromPersisted(
                BaseQuantity::fromPositionQuantity($record->positionQuantity),
                $record->totalCost,
                $record->totalProceeds,
            ),
        );
    }

    public function addPurchase(TradeQuantity $change, CostAmount $tradeCost): static
    {
        $this->costBase->addPurchase($change, $tradeCost);

        return $this;
    }

    public function addSale(TradeQuantity $tradeQuantity, ProceedsAmount $tradeProceeds): self
    {
        $this->costBase->addSale($tradeQuantity, $tradeProceeds);

        return $this;
    }

    public function markClosed(): void {}

    public function isClosed(): bool
    {
        return false;
    }

    protected function basis(): CostBase
    {
        return $this->costBase;
    }
}
