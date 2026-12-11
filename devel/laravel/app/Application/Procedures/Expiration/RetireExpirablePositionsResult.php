<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration;

final class RetireExpirablePositionsResult
{
    public function __construct(
        private readonly int $retiredCount
    ) {}

    public function retiredCount(): int
    {
        return $this->retiredCount;
    }
}

