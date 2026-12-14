<?php

declare(strict_types=1);

namespace App\Application\Contracts;

use App\Foundation\Date;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Money\Money,
    Position\Active\Model\Position,
    Position\Active\Record\PositionRecord,
    Position\Active\ValueObjects\PositionQuantity,
    Position\Expirable\Record\ExpirablePositionRecord,
};

interface PositionRepositoryContract
{
    // Commands

    public function insert(Position $position): void;

    public function updateHolding(
        SecurityNumber $securityNumber,
        PositionQuantity $quantity,
        CostAmount $totalCost,
        ProceedsAmount $totalProceeds,
        Money $remainingBasis): void;

    public function retireHolding(SecurityNumber $securityNumber): void;

    // Queries

    /** @return mixed[] */
    public function active(): array;

    /** @return ExpirablePositionRecord[] */
    public function expirableAsOf(Date $asOf): array;

    public function findBySecurityNumber(SecurityNumber $securityNumber): ?PositionRecord;
}
