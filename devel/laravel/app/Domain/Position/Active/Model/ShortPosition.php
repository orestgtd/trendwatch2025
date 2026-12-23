<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model;

use App\Domain\Confirmation\{
    Model\Confirmation,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    SecurityInfo\SecurityInfo,
    Values\PositionType,
    Values\RealizationDate,
};

use App\Domain\Position\{
    Active\Outcome\ConvertedHolding,
    Active\Model\Position,
    Active\Model\Basis\ProceedsBase,
    Active\Outcome\DecreasedHolding,
    Active\Outcome\IncreasedHolding,
    Active\Record\PositionRecord,
    Active\ValueObjects\ActivePositionQuantity,
    Active\ValueObjects\BaseQuantity,
    Active\ValueObjects\PositionQuantity,
    Active\ValueObjects\RemainingProceedsAmount,
    Assigned\Model\AssignedPosition,
};

use App\Domain\RealizedGain\{
    Model\RealizedGainBasis,
    ValueObjects\RealizationSource,
};

use App\Domain\Security\{
    ValueObjects\Description,
};

use App\Foundation\{
    Result,
};

final class ShortPosition extends Position
{
    private function __construct(
        SecurityInfo $securityInfo,
        private ProceedsBase $proceedsBase,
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
            ProceedsBase::create(
                BaseQuantity::fromPositionQuantity($positionQuantity),
                $confirmation->netProceeds(),
            ),
        );
    }

    public static function restoreFrom(PositionRecord $record): self
    {
        return new self(
            $record->securityInfo,
            ProceedsBase::fromPersisted(
                BaseQuantity::fromPositionQuantity($record->positionQuantity),
                $record->totalProceeds,
                $record->totalCost,
                RemainingProceedsAmount::fromMoney($record->remainingBasis),
            ),
        );
    }

    /** @return Result<IncreasedHolding> */
    public function buyToIncrease(Confirmation $confirmation): Result
    {
        return Result::failure(
            "Trade {$confirmation->getTradeNumber()}: Cannot buy to increase a short position."
        );
    }

    /** @return Result<DecreasedHolding> */
    public function buyToDecrease(Confirmation $confirmation): Result
    {
        $realizationDate = RealizationDate::fromTransactionDate(
            $confirmation->getTransactionDate()
        );
        $tradeQuantity = $confirmation->getTradeQuantity();
        $baseQuantity = $this->getBaseQuantity();
        $netCost = $confirmation->netCost();

        $realizedProceeds = $this->proceedsBase->addShortCover(
            $tradeQuantity,
            $netCost
        );

        $realizedGainBasis = RealizedGainBasis::create(
            $confirmation->securitySnapshot(),
            $realizationDate,
            PositionType::short(),
            RealizationSource::trade(
                $confirmation->getTradeNumber()
            ),
            $baseQuantity,
            $tradeQuantity,
            $this->getUnitType(),
            $netCost,
            $realizedProceeds,
        );

        return Result::success(
            new DecreasedHolding(
                $this,
                $realizedGainBasis,
            )
        );
    }

    /** @return Result<IncreasedHolding> */
    public function sellToIncrease(Confirmation $confirmation): Result
    {
        $this->proceedsBase->addShortSale(
            $confirmation->getTradeQuantity(),
            $confirmation->netProceeds()
        );

        return Result::success(
            new IncreasedHolding($this)
        );
    }

    /** @return Result<DecreasedHolding> */
    public function sellToDecrease(Confirmation $confirmation): Result
    {
        $tradeNumber = $confirmation->getTradeNumber();
        return Result::failure(
            "Trade {$tradeNumber}: Cannot sell to close a short position."
        );
    }

    public function getPositionType(): PositionType
    {
        return PositionType::short();
    }

    protected function basis(): ProceedsBase
    {
        return $this->proceedsBase;
    }

    /** @return Result<AssignedPosition> */
    public function toAssigned(Confirmation $assignment): Result
    {
        return AssignedPosition::tryFrom($this, $assignment);
    }

    /** @return Result<ConvertedHolding> */
    public function toConverted(
        SecurityNumber $to,
        Description $toDescription,
        ActivePositionQuantity $toQuantity,
    ): Result
    {
        return Result::failure(
            "Security {$this->getSecurityNumber()}: Converting a short position is not supported yet."
        );
    }
}
