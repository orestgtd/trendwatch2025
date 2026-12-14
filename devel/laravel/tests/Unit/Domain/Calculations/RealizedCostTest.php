<?php

namespace Tests\Unit\Domain\Calculations;

use App\Domain\{
    Calculations\RealizedCost,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingCostAmount,
    Services\DomainServices,
};

use App\Infrastructure\{
    Laravel\BrickMoney\BrickMoneyCalculator,
};

beforeEach(function () {
    DomainServices::setMoneyCalculator(new BrickMoneyCalculator());
});

it(
    'is the remaining cost times the closed quantity over the held quantity',
    function (string $remaining, int $closed, int $held, string $expected) {
        $realizedCost = RealizedCost::calculate(
            RemainingCostAmount::tryFrom($remaining)->getValue(),
            TradeQuantity::fromInt($closed),
            BaseQuantity::fromInt($held),
        );

        expect($realizedCost)->toBeMonetary(CostAmount::class, $expected, 'USD');
    }
)->with([
    'a quarter' => ['1000.00', 25, 100, '250.00'],
    'multiplies first, then rounds up' => ['10.00', 2, 3, '6.67'],
    'rounds down' => ['10.00', 1, 3, '3.33'],
    'the whole remainder' => ['750.00', 75, 75, '750.00'],
]);
