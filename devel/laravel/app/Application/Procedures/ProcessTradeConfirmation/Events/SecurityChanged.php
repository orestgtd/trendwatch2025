<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Events;

use App\Domain\{
    Confirmation\Model\Confirmation,
    Events\DomainEvent,
    Security\Outcome\SecurityOutcome,
};

final class SecurityChanged implements DomainEvent
{
    public function __construct(
        public readonly Confirmation $confirmation,
        public readonly SecurityOutcome $outcome,
    ) {}

    public function aggregateType(): string
    {
        return 'security';
    }

    public function aggregateId(): string
    {
        return (string) $this->confirmation->getSecurityNumber();
    }

    public function eventType(): string
    {
        return 'SecurityChanged';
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
