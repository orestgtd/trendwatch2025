<?php

declare(strict_types=1);

namespace App\Domain\Events;

interface DomainEvent
{
    public function aggregateType(): string;
    public function aggregateId(): string;
    public function eventType(): string;

    /** @return array<string, string> */
    public function payload(): array;
}
