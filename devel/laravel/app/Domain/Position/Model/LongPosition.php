<?php

namespace App\Domain\Position\Model;

use App\Domain\Confirmation\{
    Model\Confirmation,
    ValueObjects\CostAmount,
};

use App\Domain\Kernel\{
    Values\PositionType,
    Values\RealizationDate,
};

use App\Domain\Position\{
    Model\Position,
    Model\Basis\CostBase,
    Outcome\DecreasedHolding,
    Outcome\IncreasedHolding,
    Record\PositionRecord,
    ValueObjects\BaseQuantity,
    ValueObjects\PositionQuantity,
};

use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    ValueObjects\RealizationSource,
};

use App\Domain\Security\{
    ValueObjects\SecurityInfo,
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
        $securityNumber = $confirmation->getSecurityNumber();
        $realizationDate = RealizationDate::fromTransactionDate(
            $confirmation->getTransactionDate()
        );
        $tradeNumber = $confirmation->getTradeNumber();
        $tradeQuantity = $confirmation->getTradeQuantity();
        $baseQuantity = $this->getBaseQuantity();

        $this->costBase->addSale(
            $tradeQuantity,
            $confirmation->netProceeds()
        );

        $realizedGainBasis = RealizedGainBasis::create(
            $securityNumber,
            $realizationDate,
            PositionType::long(),
            RealizationSource::trade($tradeNumber),
            $baseQuantity,
            $tradeQuantity,
            $this->getUnitType(),
            $this->getTotalCost(),
            $this->getTotalProceeds()
        );

        return Result::success(new DecreasedHolding(
            $this,
            $realizedGainBasis,
        ));
    }

    public function markClosed(): void {}

    public function isClosed(): bool
    {
        return false;
    }

    public function getPositionType(): PositionType
    {
        return PositionType::long();
    }

    protected function basis(): CostBase
    {
        return $this->costBase;
    }
}
