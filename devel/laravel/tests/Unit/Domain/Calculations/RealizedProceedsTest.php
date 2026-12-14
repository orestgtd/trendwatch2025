<?php

namespace Tests\Unit\Domain\Calculations;

use App\Domain\{
    Calculations\RealizedProceeds,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingProceedsAmount,
    Services\DomainServices,
};

use App\Infrastructure\{
    Laravel\BrickMoney\BrickMoneyCalculator,
};

beforeEach(function () {
    DomainServices::setMoneyCalculator(new BrickMoneyCalculator());
});

it(
    'is the remaining proceeds times the closed quantity over the held quantity',
    function (string $remaining, int $closed, int $held, string $expected) {
        $realizedProceeds = RealizedProceeds::calculate(
            RemainingProceedsAmount::tryFrom($remaining)->getValue(),
            TradeQuantity::fromInt($closed),
            BaseQuantity::fromInt($held),
        );

        expect($realizedProceeds)->toBeMonetary(ProceedsAmount::class, $expected, 'USD');
    }
)->with([
    'a quarter' => ['1000.00', 25, 100, '250.00'],
    'multiplies first, then rounds up' => ['10.00', 2, 3, '6.67'],
    'rounds down' => ['10.00', 1, 3, '3.33'],
    'the whole remainder' => ['750.00', 75, 75, '750.00'],
]);
