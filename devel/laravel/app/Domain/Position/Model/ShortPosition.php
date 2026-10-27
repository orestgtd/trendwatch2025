<?php

namespace App\Domain\Position\Model;

use App\Domain\Confirmation\{
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
    ValueObjects\TradeQuantity,
};

use App\Domain\Kernel\{
    Values\PositionType,
};

use App\Domain\Position\{
    Model\Position,
    Model\Basis\ProceedsBase,
    Record\PositionRecord,
    ValueObjects\BaseQuantity,
    ValueObjects\PositionQuantity,
};

use App\Domain\Security\{
    ValueObjects\SecurityInfo,
};

final class ShortPosition extends Position
{
    private function __construct(
        SecurityInfo $securityInfo,
        private ProceedsBase $proceedsBase,
    ) {
        parent::__construct(
            $securityInfo,
            PositionType::short(),
            PositionQuantity::fromBaseQuantity($proceedsBase->getQuantity()),
        );
    }

    public static function create(
        SecurityInfo $securityInfo,
        PositionQuantity $positionQuantity,
        ProceedsAmount $totalProceeds,
    ): self {
        return new self(
            $securityInfo,
            ProceedsBase::create(
                BaseQuantity::fromPositionQuantity($positionQuantity),
                $totalProceeds,
            ),
        );
    }

    public static function fromRecord(
        PositionRecord $record
    ): self {
        return new self(
            $record->securityInfo,
            ProceedsBase::fromPersisted(
                BaseQuantity::fromPositionQuantity($record->positionQuantity),
                $record->totalProceeds,
                $record->totalCost,
            ),
        );
    }

    public function addCover(TradeQuantity $change, CostAmount $tradeCost): static
    {
        $this->proceedsBase->addShortCover($change, $tradeCost);

        return $this;
    }

    public function addShortSale(TradeQuantity $change, ProceedsAmount $tradeProceeds): static
    {
        $this->proceedsBase->addShortSale($change, $tradeProceeds);

        return $this;
    }

    public function markClosed(): void {}

    public function isClosed(): bool
    {
        return false;
    }

    protected function basis(): ProceedsBase
    {
        return $this->proceedsBase;
    }
}
