<?php

namespace Tests\Unit\Infrastructure;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
};

use App\Infrastructure\{
    BrickMoney\BrickMoneyCalculator,
};

it('divides money, rounding half up to the cent', function (string $amount, int $divisor, string $expected) {
    $result = (new BrickMoneyCalculator())->divide(
        CostAmount::tryFrom($amount)->getValue(),
        $divisor,
    );

    expect((string) $result)->toBe($expected);
})->with([
    'exact' => ['1000.00', 4, 'USD 250.00'],
    'rounds down' => ['1000.00', 3, 'USD 333.33'],
    'rounds up' => ['2.00', 3, 'USD 0.67'],
]);

it('multiplies money, rounding half up to the cent', function (string $amount, int $multiplier, string $expected) {
    $result = (new BrickMoneyCalculator())->multiply(
        CostAmount::tryFrom($amount)->getValue(),
        $multiplier,
    );

    expect((string) $result)->toBe($expected);
})->with([
    'exact' => ['45.5250', 10, 'USD 455.25'],
    'rounds down' => ['45.5201', 10, 'USD 455.20'],
    'rounds up' => ['45.5255', 10, 'USD 455.26'],
]);
