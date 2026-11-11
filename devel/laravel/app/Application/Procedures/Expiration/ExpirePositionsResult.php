<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration;

final class ExpirePositionsResult
{
    public function __construct(
        private readonly int $expiredCount
    ) {}

    public function expiredCount(): int
    {
        return $this->expiredCount;
    }
}

