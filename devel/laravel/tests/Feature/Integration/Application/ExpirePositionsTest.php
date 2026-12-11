<?php

namespace Tests\Feature\Integration\Application;

use Illuminate\Foundation\Testing\RefreshDatabase;

use Tests\Support\{
    ConfirmationsApiGivenWhenThen,
    DatabaseHasGivenWhenThen,
    PositionsApiGivenWhenThen,
};

uses(
    ConfirmationsApiGivenWhenThen::class,
    DatabaseHasGivenWhenThen::class,
    PositionsApiGivenWhenThen::class,
    RefreshDatabase::class,
);

$btoCall = [
    'trade_number' => '001733',
    'transaction_date' => '2026-01-01',
    'security_number' => '7653ZG',
    'symbol' => 'SPX',
    'description' => "CALL-100 SPX'26 JAN@4245",
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 5,
    'unit_type' => 'CONTRACTS',
    'unit_price' => '1.00',
    'commission' => '0.00',
    'us_tax' => '0.00',
    'expiration_date' => '2026-01-15',
];

it(
    'sets position quantity to zero when position expires',
    function (int $quantity) use ($btoCall) {

        // GIVEN: an open option position

        $openingTrade = [...$btoCall, 'trade_quantity' => $quantity];

        $this->givenTradeData($openingTrade);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: positions are expired as of 2026-01-31
        $this->whenExpiringPositions('2026-01-31');

        // THEN: the position quantity should be zero

        $this->thenTheResponseIsSuccessful();
        $this->thenTheExpiredCountIs(1);
        $this->thenTheDatabaseContainsPositions([
            [
                'security_number' => '7653ZG',
                'symbol' => 'SPX',
                'position_quantity' => 0,
                'unit_type' => 'CONTRACTS',
                'remaining_basis_amount' => '0.00',
                'remaining_basis_currency' => 'USD',
            ],
        ]);

        $this->thenTheDatabaseContainsEvents([
            ['aggregate_type' => 'trade'],
        ]);
    }
)->with([
    'single contract' => 1,
    'several contracts' => 5,
]);

it(
    'creates a realized gain when position expires',
    function() use ($btoCall) {

        // GIVEN: an open option position which expires on 2026-01-15

        $openingTrade = $btoCall;

        $this->givenTradeData($openingTrade);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: positions are expired as of 2026-01-31
        $this->whenExpiringPositions('2026-01-31');

        // THEN: a realized gain exists with realization source type = EXPIRATION
        $this->thenTheResponseIsSuccessful();
        $this->thenTheDatabaseContainsRealizedGains([
            [
                'security_number' => '7653ZG',
                'symbol' => 'SPX',
                'description' => "CALL-100 SPX'26 JAN@4245",
                'unit_type' => 'CONTRACTS',
                'realization_source_type' => 'EXPIRATION',
                'realization_source_reference' => '2026-01-15',
            ],
        ]);
    }
);

it(
    'does not expire a position twice',
    function () use ($btoCall) {

        // GIVEN: an open option position which expires on 2026-01-15

        $openingTrade = $btoCall;

        $this->givenTradeData($openingTrade);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // AND: the position has already been expired
        $this->whenExpiringPositions('2026-01-31');
        $this->thenTheExpiredCountIs(1);

        // WHEN: positions are expired again as of the same date
        $this->whenExpiringPositions('2026-01-31');

        // THEN: nothing is expired the second time
        $this->thenTheResponseIsSuccessful();
        $this->thenTheExpiredCountIs(0);
    }
);

it(
    'does not expire positions before their expiration date has passed',
    function (string $asOf) use ($btoCall) {

        // GIVEN: an open option position which expires on 2026-01-15

        $openingTrade = [...$btoCall, 'expiration_date' => '2026-01-15'];

        $this->givenTradeData($openingTrade);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: positions are expired as of a date that hasn't passed the expiration
        $this->whenExpiringPositions($asOf);

        // THEN: nothing is expired
        $this->thenTheResponseIsSuccessful();
        $this->thenTheExpiredCountIs(0);
    }
)->with([
    'before expiration' => '2026-01-10',
    'on expiration date' => '2026-01-15',
]);
