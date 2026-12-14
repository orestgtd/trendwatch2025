<?php

declare(strict_types=1);

namespace App\Application\Reports;

use App\Application\{
    Reports\Queries\GetActivePositionsQuery,
};

use App\Domain\{
    Position\Active\Model\Position,
};

use App\Foundation\Result;

class GetActivePositions
{
    public function __construct(
        private readonly GetActivePositionsQuery $query
    ) {}

    /** @return Result<Position[]> */
    public function handle(): Result
    {
        return Result::success(
            $this->query->all()
        );
    }
}
