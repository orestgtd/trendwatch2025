<?php

namespace App\Application\Procedures\ProcessTradeConfirmation;

use App\Application\{
    EventManager,
    Procedures\ProcessTradeConfirmation\Events\PositionChanged,
    Procedures\ProcessTradeConfirmation\Events\SecurityChanged,
    Procedures\ProcessTradeConfirmation\Events\TradeConfirmationCreated,
    Procedures\ProcessTradeConfirmation\Outcomes\TradeProcessingOutcomes,
    Procedures\ProcessTradeConfirmation\Dto\ParsedTradeData,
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
        return $this->workflow->process($parsed)
            ->onSuccess(fn (TradeProcessingOutcomes $outcomes) => $this->recordEvents($outcomes));
    }
 
    private function recordEvents(TradeProcessingOutcomes $outcomes): void
    {
        $confirmation = $outcomes->getConfirmationOutcome()->getConfirmation();

        $this->eventManager->record(new TradeConfirmationCreated($confirmation));
        $this->eventManager->record(new SecurityChanged($confirmation, $outcomes->getSecurityOutcome()));
        $this->eventManager->record(new PositionChanged($confirmation, $outcomes->getPositionOutcome()));
    }
}
