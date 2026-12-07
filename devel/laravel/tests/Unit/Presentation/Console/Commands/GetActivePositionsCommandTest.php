<?php

namespace Tests\Unit\Presentation\Console\Commands;

use Tests\{
    Support\Builders\PositionBuilder,
    TestCase,
};

use App\Presentation\{
    Console\Commands\Queries\GetActivePositionsCommand,
};

use App\Foundation\{
    Date,
    Result,
};

pest()->extend(TestCase::class);

it('reports when no positions are found', function () {
    givenActivePositionsHandles(Result::success([]));

    $this->artisan(GetActivePositionsCommand::class)
        ->expectsOutput('No positions found.')
        ->doesntExpectOutput('0 positions listed.')
        ->assertExitCode(0);
});

it('lists active positions as table rows', function () {

    $call = PositionBuilder::LongCall(Date::fromString('2022-08-19'))
        ->withSecurityNumber('R40')
        ->build();

    $stock = PositionBuilder::LongShares()
        ->withSecurityNumber('S50')
        ->build();

    givenActivePositionsHandles(Result::success([$call, $stock]));

    $this->artisan(GetActivePositionsCommand::class)
        ->expectsTable(
            ['Security', 'Symbol', 'Position Type', 'Qty', 'Cost', 'Proceeds', 'Expiration Date'],
            [
                ['R40', 'YYZ', 'LONG', '1', 'USD $0.00', 'USD $0.00', "\x1b[0;31m2022-08-19 EXPIRED\x1b[0m"],
                ['S50', 'YYZ', 'LONG', '100', 'USD $0.00', 'USD $0.00', ''],
            ],
        )
        ->expectsOutput('2 positions listed.')
        ->assertExitCode(0);
});

it('reports an error when positions cannot be listed', function () {
    givenActivePositionsHandles(Result::failure('Something went wrong'));

    $this->artisan(GetActivePositionsCommand::class)
        ->expectsOutput('Something went wrong')
        ->assertExitCode(1);
});
