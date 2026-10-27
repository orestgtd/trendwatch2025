<?php

namespace App\Domain\Position;

use App\Domain\Confirmation\{
    Model\Confirmation,
};

use App\Domain\Position\{
    Behaviour\CreateLongPosition,
    Behaviour\CreateShortPosition,
    Model\Position,
    Outcome\PositionOutcome,
};

use App\Foundation\Result;

final class PositionManager
{
    public function __construct(
        private CreateLongPosition $createLong,
        private CreateShortPosition $createShort,
    ) {}

    /** @return Result<PositionOutcome> */
    public function createPosition(Confirmation $confirmation): Result
    {
        return $confirmation->matchTradeAction(
            onBuy: fn () => $this->createLong->do($confirmation),
            onSell: fn () => $this->createShort->do($confirmation),
        );
    }

    /** @return Result<PositionOutcome> */
    public function increasePosition(
        Confirmation $confirmation,
        Position $position
    ): Result {
        return $confirmation->matchTradeAction(
            onBuy: fn () => $position->buyToIncrease($confirmation),
            onSell: fn () => $position->sellToIncrease($confirmation),
        );
    }

    /** @return Result<PositionOutcome> */
    public function decreasePosition(Confirmation $confirmation, Position $position): Result
    {
        return $confirmation->matchTradeAction(
            onBuy: fn () => $position->buyToDecrease($confirmation),
            onSell: fn () => $position->sellToDecrease($confirmation),
        );
    }
}
