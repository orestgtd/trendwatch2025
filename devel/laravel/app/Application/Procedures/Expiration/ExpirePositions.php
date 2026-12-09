<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration;

use App\Application\{
    EventManager,
    Procedures\Expiration\Events\PositionExpired as PositionExpiredEvent,
    Reports\Queries\GetExpirablePositionsQuery,
};

use App\Domain\{
    Expiration\ExpirePosition,
    Expiration\Outcome\PositionExpired,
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
            $this->tapExpiration(ExpirePosition::from($record));
        }

        return new ExpirePositionsResult(
            expiredCount: count($records)
        );
    }

    private function tapExpiration(PositionExpired $outcome): void
    {
        $this->eventManager->record(
            new PositionExpiredEvent($outcome)
        );
    }
}
