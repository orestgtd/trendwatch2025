<?php

declare(strict_types=1);

namespace App\Domain\Position\Model\Basis;

use App\Domain\Confirmation\ValueObjects\{
    CostAmount,
    ProceedsAmount,
};

use App\Domain\Position\ValueObjects\BaseQuantity;

interface PositionBasis
{
    public function getQuantity(): BaseQuantity;
    public function getTotalCost(): CostAmount;
    public function getTotalProceeds(): ProceedsAmount;
    public function expire(): PositionBasis;
}
