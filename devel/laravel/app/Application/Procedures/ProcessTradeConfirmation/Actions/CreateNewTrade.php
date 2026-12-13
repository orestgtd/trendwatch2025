<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Actions;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Dto\ParsedTradeRequestDto,
};

use App\Domain\Confirmation\{
    Builders\BuildNewConfirmation,
    Outcome\ConfirmationOutcome,
    Outcome\NewConfirmationCreated,
};
use App\Domain\Kernel\SecurityInfo\SecurityInfo;
use App\Foundation\Result;

final class CreateNewTrade
{
    /** @return Result<ConfirmationOutcome> */
    public function createNewTradeFromDto(
        ParsedTradeRequestDto $dto,
        SecurityInfo $securityInfo,
    ): Result
    {
        return Result::success(
            new NewConfirmationCreated(
                BuildNewConfirmation::from(
                    $securityInfo,
                    $dto->tradeNumber,
                    $dto->transactionDate,
                    $dto->tradeAction,
                    $dto->positionEffect,
                    $dto->tradeQuantity,
                    $dto->unitPrice,
                    $dto->commission,
                    $dto->usTax,
                    $dto->assignedOption,
                )
            )
        );
    }
}
