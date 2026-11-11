<?php

declare(strict_types=1);

namespace App\Application\Contracts;

use App\Foundation\Date;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Position\Model\Position,
    Position\Record\ExpirablePositionRecord,
    Position\Record\PositionRecord,
    Position\ValueObjects\PositionQuantity,
};

interface PositionRepositoryContract
{
    // Commands
    public function delete(Position $position): void;
    public function insert(Position $position): void;
    public function updateHolding(
        SecurityNumber $securityNumber,
        PositionQuantity $quantity,
        CostAmount $totalCost,
        ProceedsAmount $totalProceeds): void;
    public function updateQuantity(SecurityNumber $securityNumber, PositionQuantity $quantity): void;

    // Queries

    /** @return mixed[] */
    public function active(): array;

    /** @return ExpirablePositionRecord[] */
    public function expirableAsOf(Date $asOf): array;

    public function findBySecurityNumber(SecurityNumber $securityNumber): ?PositionRecord;
}
