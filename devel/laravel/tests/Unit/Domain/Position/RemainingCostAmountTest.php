<?php

namespace Tests\Unit\Domain\Position;

use App\Domain\{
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
    'is reduced by the prorated cost of the closed quantity',
    function (string $remaining, int $closed, int $held, string $expected) {
        $after = RemainingCostAmount::tryFrom($remaining)->getValue()
            ->afterClosing(TradeQuantity::fromInt($closed), BaseQuantity::fromInt($held));

        expect($after)->toBeMonetary(RemainingCostAmount::class, $expected, 'USD');
    }
)->with([
    'one quarter closed' => ['1000.00', 25, 100, '750.00'],
    'three quarters closed' => ['1000.00', 75, 100, '250.00'],
    'one third closed' => ['10.00', 1, 3, '6.67'],
    'two thirds closed' => ['10.00', 2, 3, '3.33'],
    'all closed' => ['750.00', 75, 75, '0.00'],
]);

it('is increased by the cost of a purchase', function () {
    $after = RemainingCostAmount::tryFrom('1000.00')->getValue()
        ->afterOpening(CostAmount::tryFrom('1200.00')->getValue());

    expect($after)->toBeMonetary(RemainingCostAmount::class, '2200.00', 'USD');
});
