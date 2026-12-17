<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Outcomes;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Outcomes\TradeRequestOutcomes,
};

use App\Domain\{
    Confirmation\Model\Confirmation,
    Confirmation\Outcome\ConfirmationOutcome,
    Kernel\Identifiers\SecurityNumber,
    Position\Active\Outcome\PositionOutcome,
    Position\Expirable\Outcome\RetiredHolding,
    Security\Outcome\SecurityOutcome,
};

use App\Foundation\Maybe;

final class TradeProcessingOutcomes
{
    // Construction

    public function __construct(
        private readonly TradeRequestOutcomes $requestOutcomes,
        private readonly PositionOutcome $positionOutcome,

        /** @var Maybe<RetiredHolding> */
        private readonly Maybe $retirement,
    ) {}

    public function withRetirement(RetiredHolding $retirement): self
    {
        return new self($this->requestOutcomes, $this->positionOutcome, Maybe::some($retirement));
    }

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

    /** @return Maybe<RetiredHolding> */
    public function getRetirement(): Maybe
    {
        return $this->retirement;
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
