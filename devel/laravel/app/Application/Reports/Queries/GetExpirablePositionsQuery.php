<?php

declare(strict_types=1);

namespace App\Application\Reports\Queries;

use App\Application\{
    Contracts\PositionRepositoryContract,
};

use App\Domain\{
    Position\Expirable\Record\ExpirablePositionRecord,
};

use App\Foundation\Date;

class GetExpirablePositionsQuery
{
    public function __construct(
        private readonly PositionRepositoryContract $repository
    ) {}

    /** @return ExpirablePositionRecord[] */
    public function asOf(Date $asOf): array
    {
        return $this->repository->expirableAsOf($asOf);
    }
}
