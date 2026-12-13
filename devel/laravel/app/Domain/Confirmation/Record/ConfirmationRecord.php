<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\Record;

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\TradeNumber,
    SecurityInfo\SecurityInfo,
    Values\TransactionDate,
};

use App\Domain\Confirmation\ValueObjects\{
    Commission,
    PositionEffect,
    TradeAction,
    TradeQuantity,
    UnitPrice,
    UsTax,
};

use App\Foundation\Maybe;

final class ConfirmationRecord
{
    /** @param Maybe<SecurityNumber> $assignedOption */
    public function __construct(
        public readonly SecurityInfo $securityInfo,
        public readonly TradeNumber $tradeNumber,
        public readonly TransactionDate $transactionDate,
        public readonly TradeAction $tradeAction,
        public readonly PositionEffect $positionEffect,
        public readonly TradeQuantity $tradeQuantity,
        public readonly UnitPrice $unitPrice,
        public readonly Commission $commission,
        public readonly UsTax $usTax,
        public readonly Maybe $assignedOption,
    ) {}
}
