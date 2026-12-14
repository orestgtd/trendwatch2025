<?php

declare(strict_types=1);

namespace App\Application\Reports;

use App\Application\{
    Reports\Queries\GetExpirablePositionsQuery,
};

use App\Domain\{
    Position\Active\Builders\BuildPositionFromRecord,
    Position\Active\Model\Position,
    Position\Expirable\Record\ExpirablePositionRecord,
};

use App\Foundation\{
    Date,
    Result,
};

class GetExpirablePositions
{
    public function __construct(
        private readonly GetExpirablePositionsQuery $query
    ) {}

    /** @return Result<Position[]> */
    public function handle(Date $asOf): Result
    {
        return Result::success(
            array_map(
                fn (ExpirablePositionRecord $record) =>
                    BuildPositionFromRecord::from($record->toPositionRecord()),
                $this->query->asOf($asOf),
            )
        );
    }
}
