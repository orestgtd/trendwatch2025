<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Dto\AssembledTradeData,
    Outcomes\TradeProcessingOutcomes,
    Outcomes\TradeRequestOutcomes,
    Services\AssignmentService,
    Services\PositionService,
    Services\SecurityService,
    Services\TradeService,
};

use App\Domain\{
    Confirmation\Outcome\ConfirmationOutcome,
    Kernel\Identifiers\SecurityNumber,
    Position\Active\Model\Position,
    Position\Active\Outcome\PositionOutcome,
    Position\Assigned\Model\AssignedPosition,
};

use App\Foundation\{
    Maybe,
    Result,
};

final class TradeWorkflow
{
    public function __construct(
        private PositionService $positionService,
        private SecurityService $securityService,
        private TradeService $tradeService,
        private AssignmentService $assignmentService,
    ) {}

    /** @return Result<TradeProcessingOutcomes> */
    public function process(AssembledTradeData $data): Result
    {
        return $this->determineOutcomes($data)
            ->bind(
                fn (TradeProcessingOutcomes $outcomes) => $this->processAssignment($outcomes)
            );
    }

    /** @return Result<TradeProcessingOutcomes> */
    private function determineOutcomes(AssembledTradeData $data): Result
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
        return $this->positionService->computePositionOutcome(
            $requestOutcomes->getConfirmation(),
        )->map(
            fn (PositionOutcome $positionOutcome) =>
                new TradeProcessingOutcomes($requestOutcomes, $positionOutcome, Maybe::none())
        );
    }

    /** @return Result<TradeProcessingOutcomes> */
    private function processAssignment(TradeProcessingOutcomes $outcomes): Result
    {
        return $outcomes->matchAssignedOption(

            // No assignment; nothing more to do
            onNone: fn () => Result::success($outcomes),

            // Forced by an assignment: retire the assigned option
            onSome: fn (SecurityNumber $option) =>
                $this->assignmentService
                    ->findOptionToRetire($option)
                    ->bind(fn (Position $position) => $position->toAssigned($outcomes->getConfirmation()))
                    ->map(fn (AssignedPosition $assigned) => $outcomes->withRetirement($assigned->retire())),
        );
    }
}
