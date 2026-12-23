<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction\Events;

use App\Domain\{
    Events\DomainEvent,
    Position\Active\Outcome\ConvertedHolding,
};

final class PositionConverted implements DomainEvent
{
    public function __construct(
        public readonly ConvertedHolding $outcome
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
        return 'PositionConverted';
    }

    /** @return mixed[] */
    public function payload(): array
    {
        return [];
    }
}
