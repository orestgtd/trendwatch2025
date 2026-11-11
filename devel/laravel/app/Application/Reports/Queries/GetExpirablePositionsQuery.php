<?php

declare(strict_types=1);

namespace App\Application\Reports\Queries;

use App\Application\{
    Contracts\PositionRepositoryContract,
};

use App\Domain\Position\{
    Model\ExpirablePosition,
    Record\ExpirablePositionRecord,
};

use App\Foundation\Date;

class GetExpirablePositionsQuery
{
    public function __construct(
        private readonly PositionRepositoryContract $repository
    ) {}

    /** @return ExpirablePosition[] */
    public function asOf(Date $asOf): array
    {
        return array_map(
            fn (ExpirablePositionRecord $record) => ExpirablePosition::fromRecord($record),
            $this->repository->expirableAsOf($asOf),
        );
    }
}
