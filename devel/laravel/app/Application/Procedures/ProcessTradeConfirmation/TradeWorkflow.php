<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Dto\AssembledTradeData,
    Lookups\PositionLookup,
    Outcomes\TradeProcessingOutcomes,
    Outcomes\TradeRequestOutcomes,
    Services\PositionService,
    Services\SecurityService,
    Services\TradeService,
};

use App\Domain\{
    Confirmation\Outcome\ConfirmationOutcome,
    Kernel\Identifiers\SecurityNumber,
    Position\Active\Outcome\PositionOutcome,
    Position\Active\Model\Position,
};

use App\Foundation\Result;

final class TradeWorkflow
{
    public function __construct(
        private PositionService $positionService,
        private SecurityService $securityService,
        private TradeService $tradeService,
        private PositionLookup $positionLookup,
    ) {}

    /** @return Result<TradeProcessingOutcomes> */
    public function process(AssembledTradeData $data): Result
    {
        return $this->determineOutcomes($data)
            ->bind(fn (TradeProcessingOutcomes $outcomes) => $this->checkAssignedOption($outcomes));
    }

    /** @return Result<TradeProcessingOutcomes> */
    private function determineOutcomes(AssembledTradeData $data): Result
    {
        return $this->determineConfirmationOutcome($data)
            ->bind(fn (ConfirmationOutcome $confirmation) => $this->determineSecurityOutcome($data, $confirmation))
            ->bind(fn (TradeRequestOutcomes $outcomes) => $this->determinePositionOutcome($outcomes));
    }

    /** @return Result<TradeProcessingOutcomes> */
    private function checkAssignedOption(TradeProcessingOutcomes $outcomes): Result
    {
        return $outcomes->getConfirmationOutcome()->getConfirmation()->getAssignedOption()->match(
            onNone: fn () => Result::success($outcomes),
            onSome: fn (SecurityNumber $option) => $this->positionLookup->matchBySecurityNumber(
                $option,
                onNotFound: fn () => Result::failure("Assigned option {$option} has no open position"),
                onExists: fn (Position $position) => Result::success($outcomes),
            ),
        );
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
        return $this->positionService->computePositionOutcome(
            $requestOutcomes->getConfirmation(),
        )->map(
            fn (PositionOutcome $positionOutcome) =>
                new TradeProcessingOutcomes($requestOutcomes, $positionOutcome)
        );
    }
}
