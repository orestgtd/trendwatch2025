<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration\Events;

use App\Domain\{
    Position\Expirable\Outcome\RetiredHolding,
    Events\DomainEvent,
};

final class PositionRetired implements DomainEvent
{
    public function __construct(
        public readonly RetiredHolding $outcome
    ) {}

    public function aggregateType(): string
    {
        return 'position';
    }

    public function aggregateId(): string
    {
        return (string) $this->outcome->getSecurityNumber();
    }

    public function eventType(): string
    {
        return 'PositionExpired';
    }

    /** @return mixed[] */
    public function payload(): array
    {
        // determine the minimum historical data needed to reconstruct
        // the expiration event
        return [];
    }
}
