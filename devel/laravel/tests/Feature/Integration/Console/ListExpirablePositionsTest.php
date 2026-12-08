<?php

namespace Tests\Feature\Integration\Console;

use Illuminate\Foundation\Testing\RefreshDatabase;

use Tests\Support\{
    ConfirmationsApiGivenWhenThen,
};

uses(
    ConfirmationsApiGivenWhenThen::class,
    RefreshDatabase::class,
);

$btoCall = [
    'trade_number' => '001733',
    'transaction_date' => '2026-01-01',
    'security_number' => '7653ZG',
    'symbol' => 'SPX',
    'description' => "CALL-100 SPX'26 4245",
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 5,
    'unit_type' => 'CONTRACTS',
    'unit_price' => '1.00',
    'commission' => '0.00',
    'us_tax' => '0.00',
    'expiration_date' => '2099-12-31',
];

it(
    'lists expirable positions from the database',
    function () use ($btoCall) {

        // GIVEN: an open option position whose expiration date has passed
        $this->givenTradeData([
            ...$btoCall,
            'expiration_date' => '2026-01-15',
        ]);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: expirable positions are listed
        // THEN: the position is listed
        $this->artisan('list:expired', ['--as-of' => '2026-01-31'])
            ->expectsOutput('1 positions listed.')
            ->assertSuccessful();
    }
);
