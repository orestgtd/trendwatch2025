<?php

namespace Tests\Unit\Presentation\Console\Commands;

use Tests\{
    Support\Builders\PositionBuilder,
    TestCase,
};

use App\Presentation\{
    Console\Commands\Queries\GetExpirablePositionsCommand,
};

use App\Foundation\{
    Date,
    Result,
};

pest()->extend(TestCase::class);

it('lists one expirable position', function () {

    // Arrange one position

    $position1 = PositionBuilder::LongCall(
        expirationDate: Date::fromString('2022-08-19')
    )
        ->withSecurityNumber('R40')
        ->build();

    givenExpirablePositionHandles(
        Result::success([$position1])
    );

    // Act & Assert
    $this->artisan(GetExpirablePositionsCommand::class)
        ->expectsTable(
            ['Security', 'Symbol', 'Position Type', 'Qty', 'Cost', 'Proceeds', 'Expiration Date'],
            [['R40', 'YYZ', 'LONG', '1', 'USD $0.00', 'USD $0.00', "\x1b[0;31m2022-08-19 EXPIRED\x1b[0m"]],
        )
        ->expectsOutput('1 positions listed.')
        ->assertExitCode(0);
});

it('lists two expirable positions', function () {

    // Arrange two positions

    $position1 = PositionBuilder::LongCall(Date::fromString('2022-08-19'))
        ->withSecurityNumber('R40')
        ->build();
    $position2 = PositionBuilder::LongCall(Date::fromString('2022-08-19'))
        ->withSecurityNumber('R50')
        ->build();

    givenExpirablePositionHandles(
        Result::success([
            $position1,
            $position2,
        ])
    );

    // Act & Assert
    $this->artisan(GetExpirablePositionsCommand::class)
        ->expectsOutput('2 positions listed.')
        ->assertExitCode(0);
});

it('reports when no expired positions are found', function () {

    // Arrange zero positions
    givenExpirablePositionHandles(
        Result::success([])
    );

    // Act & Assert
    $this->artisan(GetExpirablePositionsCommand::class)
        ->expectsOutput('No expired positions found.')
        ->doesntExpectOutput('0 positions listed.')
        ->assertExitCode(0);
});

it('reports an error when expirable positions fail to list', function () {
    givenExpirablePositionHandles(Result::failure('Something went wrong'));

    $this->artisan(GetExpirablePositionsCommand::class)
        ->expectsOutput('Something went wrong')
        ->assertExitCode(1);
});

it('passes the supplied as-of date to the use case', function () {
    givenExpirablePositionsHandlesAsOf('2026-01-31', Result::success([]));

    $this->artisan(
        GetExpirablePositionsCommand::class,
        ['--as-of' => '2026-01-31']
    )->assertSuccessful();
});
