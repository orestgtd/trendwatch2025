<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model;

use App\Domain\Confirmation\{
    Model\Confirmation,
};

use App\Domain\Kernel\{
    SecurityInfo\SecurityInfo,
    Values\PositionType,
    Values\RealizationDate,
};

use App\Domain\Position\{
    Active\Model\Position,
    Active\Model\Basis\CostBase,
    Active\Outcome\DecreasedHolding,
    Active\Outcome\IncreasedHolding,
    Active\Record\PositionRecord,
    Active\ValueObjects\BaseQuantity,
    Active\ValueObjects\PositionQuantity,
    Active\ValueObjects\RemainingCostAmount,
    Assigned\Model\AssignedPosition,
};

use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    ValueObjects\RealizationSource,
};

use App\Foundation\{
    Result,
};

final class LongPosition extends Position
{
    private function __construct(
        SecurityInfo $securityInfo,
        private CostBase $costBase,
    ) {
        parent::__construct(
            $securityInfo,
        );
    }

    public static function createFrom(Confirmation $confirmation): self
    {
        $positionQuantity = PositionQuantity::fromTradeQuantity(
            $confirmation->getTradeQuantity()
        );

        return new self(
            $confirmation->getSecurityInfo(),
            CostBase::create(
                BaseQuantity::fromPositionQuantity($positionQuantity),
                $confirmation->netCost(),
            ),
        );
    }

    public static function restoreFrom(PositionRecord $record): self
    {
        return new self(
            $record->securityInfo,
            CostBase::fromPersisted(
                BaseQuantity::fromPositionQuantity($record->positionQuantity),
                $record->totalCost,
                $record->totalProceeds,
                RemainingCostAmount::fromMoney($record->remainingBasis),
            ),
        );
    }

    /** @return Result<IncreasedHolding> */
    public function buyToIncrease(Confirmation $confirmation): Result
    {
        $this->costBase->addPurchase(
            $confirmation->getTradeQuantity(),
            $confirmation->netCost()
        );

        return Result::success(
            new IncreasedHolding($this)
        );
    }

    /** @return Result<DecreasedHolding> */
    public function buyToDecrease(Confirmation $confirmation): Result
    {
        $tradeNumber = $confirmation->getTradeNumber();
        return Result::failure(
            "Trade {$tradeNumber}: Cannot buy to decrease a long position."
        );
    }

    /** @return Result<IncreasedHolding> */
    public function sellToIncrease(Confirmation $confirmation): Result
    {
        $tradeNumber = $confirmation->getTradeNumber();
        return Result::failure(
            "Trade {$tradeNumber}: Cannot sell to increase a long position."
        );
    }

    /** @return Result<DecreasedHolding> */
    public function sellToDecrease(Confirmation $confirmation): Result
    {
        $realizationDate = RealizationDate::fromTransactionDate(
            $confirmation->getTransactionDate()
        );
        $tradeQuantity = $confirmation->getTradeQuantity();
        $baseQuantity = $this->getBaseQuantity();
        $netProceeds = $confirmation->netProceeds();

        $realizedCost = $this->costBase->addSale(
            $tradeQuantity,
            $netProceeds
        );

        $realizedGainBasis = RealizedGainBasis::create(
            $confirmation->securitySnapshot(),
            $realizationDate,
            PositionType::long(),
            RealizationSource::trade(
                $confirmation->getTradeNumber()
            ),
            $baseQuantity,
            $tradeQuantity,
            $this->getUnitType(),
            $realizedCost,
            $netProceeds,
        );

        return Result::success(new DecreasedHolding(
            $this,
            $realizedGainBasis,
        ));
    }

    public function getPositionType(): PositionType
    {
        return PositionType::long();
    }

    protected function basis(): CostBase
    {
        return $this->costBase;
    }

    /** @return Result<AssignedPosition> */
    public function toAssigned(Confirmation $assignment): Result
    {
        return Result::failure(
            "Trade {$assignment->getTradeNumber()}: Cannot assign a long position."
        );
    }
}
