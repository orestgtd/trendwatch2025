<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\Builders;

use App\Domain\Confirmation\Model\Confirmation;

use App\Domain\Confirmation\ValueObjects\{
    Commission,
    PositionEffect,
    TradeAction,
    TradeQuantity,
    UnitPrice,
    UsTax,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\TradeNumber,
    SecurityInfo\SecurityInfo,
    Values\TransactionDate,
};

use App\Foundation\Maybe;

final class BuildNewConfirmation
{
    /** @param Maybe<SecurityNumber> $assignedOption */
    public static function from(
        SecurityInfo $securityInfo,
        TradeNumber $tradeNumber,
        TransactionDate $transactionDate,
        TradeAction $tradeAction,
        PositionEffect $positionEffect,
        TradeQuantity $tradeQuantity,
        UnitPrice $unitPrice,
        Commission $commission,
        UsTax $usTax,
        Maybe $assignedOption,
    ): Confirmation {
        return Confirmation::create(
            $securityInfo,
            $tradeNumber,
            $transactionDate,
            $tradeAction,
            $positionEffect,
            $tradeQuantity,
            $unitPrice,
            $commission,
            $usTax,
            $assignedOption,
        );
    }
}
