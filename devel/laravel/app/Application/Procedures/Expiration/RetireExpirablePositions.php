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

class RetireExpirablePositions
{
    public function __construct(
        private readonly GetExpirablePositionsQuery $query,
        private readonly EventManager $eventManager,
    ) {}

    public function handle(Date $asOf): RetireExpirablePositionsResult
    {
        $count = Collection::from(
            $this->query->asOf($asOf)
        )->map(fn (ExpirablePositionRecord $record) => ExpirablePosition::from($record))
        ->map(fn (ExpirablePosition $expirable) => $expirable->retire())
        ->each(fn (RetiredHolding $outcome) => $this->tapRetirement($outcome))
        ->count();

        return new RetireExpirablePositionsResult(
            retiredCount: $count
        );
    }

    private function tapRetirement(RetiredHolding $outcome): void
    {
        $this->eventManager->record(
            new PositionRetired($outcome)
        );
    }
}
