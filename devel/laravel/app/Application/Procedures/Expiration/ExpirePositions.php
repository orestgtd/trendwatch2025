<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration;

use App\Application\{
    EventManager,
    Procedures\Expiration\Events\PositionRetired,
    Reports\Queries\GetExpirablePositionsQuery,
};

use App\Domain\{
    Position\Expirable\RetireExpirablePosition,
    Position\Expirable\Outcome\RetiredHolding,
};

use App\Foundation\{
    Date,
};

class ExpirePositions
{
    public function __construct(
        private readonly GetExpirablePositionsQuery $query,
        private readonly EventManager $eventManager,
    ) {}

    public function handle(Date $asOf): ExpirePositionsResult
    {
        $records = $this->query->asOf($asOf);

        foreach ($records as $record) {
            $this->tapExpiration(RetireExpirablePosition::from($record));
        }

        return new ExpirePositionsResult(
            expiredCount: count($records)
        );
    }

    private function tapExpiration(RetiredHolding $outcome): void
    {
        $this->eventManager->record(
            new PositionRetired($outcome)
        );
    }
}
