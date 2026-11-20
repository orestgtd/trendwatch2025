<?php

namespace Tests\Unit\Presentation\Console\Commands;

use Tests\{
    Support\Builders\RealizedGainBasisBuilder,
    TestCase,
};

pest()->extend(TestCase::class);

it('lists realized gains', function() {

    // Arrange

    $gain = RealizedGainBasisBuilder::gainFromBuyToCloseLongPosition()
        ->buildRecord();

    givenRealizedGainsFoundInRepository([
        $gain
    ]);

    // Act & Assert
    $this->artisan('list:realized_gains')
        ->expectsTable(
            ['Security', 'Realization Date', 'Position Type', 'Base Qty', 'Trade Qty', 'Unit Type', 'Cost', 'Proceeds', 'Realization Source'],
            [
                [
                    'MSFT', '2026-01-31', 'LONG', '100', '100',
                    'SHARES', 'USD $28500.00', 'USD $30250.00', 'TRADE T0001'
                ],
            ],
        )
        ->expectsOutput('1 realized gains listed.')
        ->assertExitCode(0);
});
