<?php

declare(strict_types=1);

namespace App\Application\Procedures\Expiration;

use App\Application\{
    EventManager,
    Procedures\Expiration\Events\PositionRetired,
    Reports\Queries\GetExpirablePositionsQuery,
};

use App\Domain\{
    Position\Expirable\Model\ExpirablePosition,
    Position\Expirable\Outcome\RetiredHolding,
    Position\Expirable\Record\ExpirablePositionRecord,
};

use App\Foundation\{
    Collection,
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
        $count = Collection::from(
            $this->query->asOf($asOf)
        )->map(fn (ExpirablePositionRecord $record) => ExpirablePosition::from($record))
        ->map(fn (ExpirablePosition $expirable) => $expirable->retire())
        ->each(fn (RetiredHolding $outcome) => $this->tapExpiration($outcome))
        ->count();

        return new ExpirePositionsResult(
            expiredCount: $count
        );
    }

    private function tapExpiration(RetiredHolding $outcome): void
    {
        $this->eventManager->record(
            new PositionRetired($outcome)
        );
    }
}
