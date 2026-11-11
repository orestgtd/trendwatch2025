<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Services;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Actions\CreateNewTrade,
    Dto\ParsedTradeRequestDto,
    Lookups\TradeLookup,
};

use App\Domain\{
    Confirmation\Outcome\ConfirmationOutcome,
    Kernel\SecurityInfo\SecurityInfo,
};

use App\Foundation\Result;

class TradeService
{
    public function __construct(
        private readonly TradeLookup $lookup,
        private readonly CreateNewTrade $createTrade,
    ) {}

    /** @return Result<ConfirmationOutcome> */
    public function processConfirmationRequest(
        ParsedTradeRequestDto $requestDto,
        SecurityInfo $securityInfo,
    ): Result {
        $tradeNumber = $requestDto->tradeNumber;

        return $this->lookup->matchByTradeNumber(
            $requestDto->tradeNumber,
            onNotFound: fn () => $this->createTrade->createNewTradeFromDto(
                $requestDto, $securityInfo
            ),
            onExists: fn () => Result::failure("Found duplicated trade number {$tradeNumber}.")
        );
    }
}
