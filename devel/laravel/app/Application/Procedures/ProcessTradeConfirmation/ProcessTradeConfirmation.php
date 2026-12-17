<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation;

use App\Application\{
    EventManager,
    Procedures\Expiration\Events\PositionRetired,
};

use App\Application\Procedures\ProcessTradeConfirmation\{
    Dto\AssembledTradeData,
    Dto\ParsedTradeData,
    Events\PositionChanged,
    Events\SecurityChanged,
    Events\TradeConfirmationCreated,
    Outcomes\TradeProcessingOutcomes,
};

use App\Domain\{
    Position\Expirable\Outcome\RetiredHolding,
};

use App\Foundation\Result;

final class ProcessTradeConfirmation
{
    public function __construct(
        private readonly TradeWorkflow $workflow,
        private readonly EventManager $eventManager,
    ) {}

    /** @return Result<TradeProcessingOutcomes> */
    public function handle(ParsedTradeData $parsed): Result
    {
        return AssembledTradeData::tryFrom($parsed)
            ->bind(fn (AssembledTradeData $data) => $this->workflow->process($data))
            ->onSuccess(fn (TradeProcessingOutcomes $outcomes) => $this->recordEvents($outcomes));
    }
 
    private function recordEvents(TradeProcessingOutcomes $outcomes): void
    {
        $confirmation = $outcomes->getConfirmationOutcome()->getConfirmation();

        $this->eventManager->record(new TradeConfirmationCreated($confirmation));
        $this->eventManager->record(new SecurityChanged($confirmation, $outcomes->getSecurityOutcome()));
        $this->eventManager->record(new PositionChanged($confirmation, $outcomes->getPositionOutcome()));

        $outcomes->getRetirement()->tap(
            fn (RetiredHolding $retired) => $this->eventManager->record(new PositionRetired($retired))
        );
    }
}
