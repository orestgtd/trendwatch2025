<?php

namespace Tests\Unit\Domain\Calculations;

use App\Domain\{
    Calculations\GainOrLoss,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Services\DomainServices,
};

use App\Infrastructure\{
    Laravel\BrickMoney\BrickMoneyCalculator,
};

beforeEach(function () {
    DomainServices::setMoneyCalculator(new BrickMoneyCalculator());
});

it(
    'is proceeds minus cost',
    function (string $proceeds, string $cost, string $expected) {
        $gainOrLoss = GainOrLoss::calculate(
            ProceedsAmount::tryFrom($proceeds)->getValue(),
            CostAmount::tryFrom($cost)->getValue(),
        );

        expect((string) $gainOrLoss)->toBe($expected);
    }
)->with([
    'a loss' => ['996.76', '2111.24', 'USD -1114.48'],
    'a gain' => ['2548.75', '1259.25', 'USD 1289.50'],
]);
