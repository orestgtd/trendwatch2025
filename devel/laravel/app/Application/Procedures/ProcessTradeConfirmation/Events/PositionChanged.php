<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Events;

use App\Domain\{
    Confirmation\Model\Confirmation,
    Events\DomainEvent,
    Position\Active\Outcome\PositionOutcome,
};

final class PositionChanged implements DomainEvent
{
    public function __construct(
        public readonly Confirmation $confirmation,
        public readonly PositionOutcome $outcome,
    ) {}

    public function aggregateType(): string
    {
        return 'position';
    }

    public function aggregateId(): string
    {
        return (string) $this->outcome->getPosition()->getSecurityNumber();
    }

    public function eventType(): string
    {
        return 'PositionChanged';
    }

    /** @return array<string, string> */
    public function payload(): array
    {
        return [
            'security_number' => $this->aggregateId(),
            'trade_number' => (string) $this->confirmation->getTradeNumber(),
        ];
    }
}
