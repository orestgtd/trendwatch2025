<?php

declare(strict_types=1);

namespace App\Domain\Position\Assigned\Model;

use App\Domain\{
    Confirmation\Model\Confirmation,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Values\RealizationDate,
    Position\Active\Model\ShortPosition,
    Position\Expirable\Outcome\RetiredHolding,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\ValueObjects\RealizationSource,
};

use App\Foundation\Result;

final class AssignedPosition
{
    private function __construct(
        private readonly ShortPosition $option,
        private readonly Confirmation $assignment
    ) {}

    /** @return Result<self> */
    public static function tryFrom(
        ShortPosition $option,
        Confirmation $assignment
    ): Result {
        return Result::success(new self($option, $assignment));
    }

    public function retire(): RetiredHolding
    {
        $option = $this->option;
        $remaining = $option->getRemainingBasis();

        $realizedGainBasis = RealizedGainBasis::create(
            $option->snapshot(),
            RealizationDate::fromTransactionDate($this->assignment->getTransactionDate()),
            $option->getPositionType(),
            RealizationSource::assignment($this->assignment->getTradeNumber()),
            $option->getBaseQuantity(),
            $option->getPositionQuantity()->toTradeQuantity(),
            $option->getUnitType(),
            CostAmount::zero($remaining->getCurrency()),
            ProceedsAmount::create($remaining->getAmount(), $remaining->getCurrency()),
        );

        return RetiredHolding::create($option->toRetired(), $realizedGainBasis);
    }
}
