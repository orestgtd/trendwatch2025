<?php

namespace App\Domain\Position\Behaviour;

use App\Domain\{
    Confirmation\Model\Confirmation,
    Position\Model\ShortPosition,
    Position\Outcome\NewPositionCreated,
};

use App\Foundation\Result;

final class CreateShortPosition
{
   /** @return Result<NewPositionCreated> */
    public function do(Confirmation $confirmation): Result
    {
        return Result::success(
            new NewPositionCreated(
                ShortPosition::createFrom($confirmation)
            )
        );
    }
}
