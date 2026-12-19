<?php

namespace Tests\Feature\Integration\Application;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\{
    ConfirmationsApiGivenWhenThen,
    DatabaseHasGivenWhenThen,
};

uses(
    ConfirmationsApiGivenWhenThen::class,
    DatabaseHasGivenWhenThen::class,
    RefreshDatabase::class,
);

$base = [
    'trade_number' => '000945',
    'transaction_date' => '2022-12-19',
    'security_number' => '219794',
    'symbol' => 'DVN',
    'description' => 'DEVON ENERGY CORP',
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 10,
    'unit_type' => 'SHARES',
    'unit_price' => '40.00',
    'commission' => '0.00',
    'us_tax' => '0.00',
    'expiration_date' => null,
];

it(
    'accepts a sell with a four-decimal unit price',
    function () use ($base) {

        // GIVEN: buy to open with 2 decimals in price
        $this->givenTradeData([
            ...$base,
            'trade_number' => '000945',
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'trade_quantity' => 10,
            'unit_price' => '40.00',
        ]);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: sell to close with 4 decimals in price
        $this->givenTradeData([
            ...$base,
            'trade_number' => '000946',
            'trade_action' => 'SELL',
            'position_effect' => 'CLOSE',
            'trade_quantity' => 10,
            'unit_price' => '45.5201',
        ]);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // THEN the positions and realized gains are processed successfully

        $this->thenTheDatabaseContainsPositions([
            [
                'security_number' => '219794',
                'position_quantity' => 0,
            ],
        ]);

        $this->thenTheDatabaseContainsRealizedGains([
            [
                'proceeds_amount' => '455.20',
                'proceeds_currency' => 'USD',
            ],
        ]);
    }
);
