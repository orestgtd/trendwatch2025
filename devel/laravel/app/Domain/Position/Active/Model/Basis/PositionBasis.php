<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model\Basis;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Money\Money,
    Position\Active\ValueObjects\BaseQuantity,
};

interface PositionBasis
{
    public function getQuantity(): BaseQuantity;
    public function getTotalCost(): CostAmount;
    public function getTotalProceeds(): ProceedsAmount;
    public function getRemainingBasis(): Money;
    public function retire(): PositionBasis;
}
