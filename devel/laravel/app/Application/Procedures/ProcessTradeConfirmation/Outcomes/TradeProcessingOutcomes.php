<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Outcomes;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Outcomes\TradeRequestOutcomes,
};

use App\Domain\{
    Confirmation\Model\Confirmation,
    Confirmation\Outcome\ConfirmationOutcome,
    Position\Active\Outcome\PositionOutcome,
    Kernel\Identifiers\SecurityNumber,
    Security\Outcome\SecurityOutcome,
};

final class TradeProcessingOutcomes
{
    public function __construct(
        private readonly TradeRequestOutcomes $requestOutcomes,
        private readonly PositionOutcome $positionOutcome,
    ) {}

    // Outcome getters

    public function getConfirmationOutcome(): ConfirmationOutcome
    {
        return $this->requestOutcomes->confirmationOutcome;
    }

    public function getSecurityOutcome(): SecurityOutcome
    {
        return $this->requestOutcomes->securityOutcome;
    }

    public function getPositionOutcome(): PositionOutcome
    {
        return $this->positionOutcome;
    }

    // Ancillary getters

    public function getConfirmation(): Confirmation
    {
        return $this->getConfirmationOutcome()->getConfirmation();
    }

    // Match functions

    /**
     * @template T
     * @param callable(): T $onNone
     * @param callable(SecurityNumber): T $onSome
     * @return T
     */
    public function matchAssignedOption(callable $onNone, callable $onSome): mixed
    {
        return $this
            ->getConfirmation()
            ->matchAssignedOption(
                onSome: $onSome,
                onNone: $onNone
            );
    }
}
