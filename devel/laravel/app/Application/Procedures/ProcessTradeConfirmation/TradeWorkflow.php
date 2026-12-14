<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Dto\AssembledTradeData,
    Outcomes\TradeProcessingOutcomes,
    Outcomes\TradeRequestOutcomes,
    Services\PositionProcessor,
    Services\SecurityService,
    Services\TradeService,
};

use App\Domain\{
    Confirmation\Outcome\ConfirmationOutcome,
    Position\Active\Outcome\PositionOutcome,
};

use App\Foundation\Result;

final class TradeWorkflow
{
    public function __construct(
        private PositionProcessor $positionProcessor,
        private SecurityService $securityService,
        private TradeService $tradeService,
    ) {}

    /** @return Result<TradeProcessingOutcomes> */
    public function process(AssembledTradeData $data): Result
    {
        return $this->determineConfirmationOutcome($data)
            ->bind(fn (ConfirmationOutcome $confirmation) => $this->determineSecurityOutcome($data, $confirmation))
            ->bind(fn (TradeRequestOutcomes $outcomes) => $this->determinePositionOutcome($outcomes));
    }

    /** @return Result<ConfirmationOutcome> */
    private function determineConfirmationOutcome(AssembledTradeData $data): Result
    {
        return $this->tradeService->processConfirmationRequest($data->trade, $data->securityInfo);
    }

    /** @return Result<TradeRequestOutcomes> */
    private function determineSecurityOutcome(AssembledTradeData $data, ConfirmationOutcome $confirmationOutcome): Result
    {
        return $this->securityService->processSecurityRequest($data->security)
            ->map(fn ($securityOutcome) =>
                new TradeRequestOutcomes($confirmationOutcome, $securityOutcome)
            );
    }

    /** @return Result<TradeProcessingOutcomes> */
    private function determinePositionOutcome(TradeRequestOutcomes $requestOutcomes): Result
    {
        return $this->positionProcessor->computePositionOutcome(
            $requestOutcomes->getConfirmation(),
        )->map(
            fn (PositionOutcome $positionOutcome) =>
                new TradeProcessingOutcomes($requestOutcomes, $positionOutcome)
        );
    }
}
