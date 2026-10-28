<?php

namespace App\Domain\Position\Behaviour;

use App\Domain\{
    Confirmation\Model\Confirmation,
    Position\Model\LongPosition,
    Position\Outcome\NewPositionCreated,
};

use App\Foundation\Result;

final class CreateLongPosition
{
    /** @return Result<NewPositionCreated> */
    public function do(Confirmation $confirmation): Result
    {
        return Result::success(
            new NewPositionCreated(
                LongPosition::createFrom($confirmation)
            )
        );
    }
}
