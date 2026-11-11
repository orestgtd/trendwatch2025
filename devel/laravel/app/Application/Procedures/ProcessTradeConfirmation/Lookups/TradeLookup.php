<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Lookups;

use App\Application\Contracts\{
    TradeRepositoryContract,
};

use App\Domain\{
    Kernel\Identifiers\TradeNumber,
    Confirmation\Builders\BuildConfirmationFromRecord,
    Confirmation\Model\Confirmation,
    Confirmation\Outcome\ConfirmationOutcome,
 };

use App\Foundation\Result;

final class TradeLookup
{
    public function __construct(
        private readonly TradeRepositoryContract $repository
    ){}

    /**
     * @param callable(Confirmation): Result<ConfirmationOutcome> $onExists
     * @param callable(): Result<ConfirmationOutcome> $onNotFound
     *
     * @return Result<ConfirmationOutcome>
     */
    public function matchByTradeNumber(
        TradeNumber $tradeNumber,
        callable $onExists,
        callable $onNotFound,
    ): Result {

        $persisted = $this->repository->findByTradeNumber($tradeNumber);

        return is_null($persisted)
            ? $onNotFound()
            : $onExists(BuildConfirmationFromRecord::from($persisted));
     }
}
