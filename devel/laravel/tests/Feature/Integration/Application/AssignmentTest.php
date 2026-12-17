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

$stoPut = [
    'trade_number' => '590247',
    'transaction_date' => '2022-12-15',
    'security_number' => '77JQD8',
    'symbol' => 'DVN',
    'description' => "PUT -100 DVN'23 JA@71",
    'trade_action' => 'SELL',
    'position_effect' => 'OPEN',
    'trade_quantity' => 1,
    'unit_type' => 'CONTRACTS',
    'unit_price' => '10.00',
    'commission' => '0.00',
    'us_tax' => '0.00',
    'expiration_date' => '2023-01-06',
];

$assignedBuy = [
    'trade_number' => '000945',
    'transaction_date' => '2022-12-19',
    'security_number' => '219794',
    'symbol' => 'DVN',
    'description' => 'DEVON ENERGY CORP',
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 100,
    'unit_type' => 'SHARES',
    'unit_price' => '71.00',
    'commission' => '15.00',
    'us_tax' => '0.00',
    'expiration_date' => null,
    'assigned_option' => '77JQD8',
];

it(
    'retires the option of an assigned trade',
    function () use ($stoPut, $assignedBuy) {

        // GIVEN: an open short put
        $this->givenTradeData($stoPut);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: the stock trade from its assignment arrives
        $this->givenTradeData($assignedBuy);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // THEN: the put is retired and the assigned shares are held
        $this->thenTheDatabaseContainsPositions([
            [
                'security_number' => '77JQD8',
                'position_quantity' => 0,
            ],
            [
                'security_number' => '219794',
                'position_quantity' => 100,
            ],
        ]);

        // AND: the put's realized gain basis is recorded, sourced from the assignment
        $this->thenTheDatabaseContainsRealizedGains([
            [
                'security_number' => '77JQD8',
                'realization_date' => '2022-12-19',
                'realization_source_type' => 'ASSIGNMENT',
                'realization_source_reference' => '000945',
                'proceeds_amount' => '1000.00',
                'proceeds_currency' => 'USD',
                'cost_amount' => '0.00',
                'cost_currency' => 'USD',
            ],
        ]);
    }
);

it(
    'records the option of an assigned trade',
    function () use ($stoPut, $assignedBuy) {

        // GIVEN: an open short put
        $this->givenTradeData($stoPut);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful('Opening the put failed');

        // WHEN: the stock trade from its assignment arrives
        $this->givenTradeData($assignedBuy);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful('The assigned trade failed');

        // THEN: the trade is recorded as an assignment
        $this->thenTheDatabaseContainsTrades([
            [
                'trade_number' => '000945',
                'assigned_option' => '77JQD8',
            ],
        ]);
    }
);

it(
    'treats a blank assigned option as no assignment',
    function () use ($stoPut) {

        // GIVEN: a trade whose assigned option is blank
        $this->givenTradeData([...$stoPut, 'assigned_option' => '']);

        // WHEN: it is submitted
        $this->whenSubmittingTrades();

        // THEN: it is accepted as the trader's own trade
        $this->thenTheResponseIsSuccessful();
        $this->thenTheDatabaseContainsTrades([
            [
                'trade_number' => '590247',
                'assigned_option' => null,
            ],
        ]);
    }
);

it(
    'rejects an assigned trade whose option is not open',
    function () use ($assignedBuy) {

        // GIVEN: no open position in the assigned option
        $this->givenTradeData($assignedBuy);

        // WHEN: the stock trade from its assignment arrives
        $this->whenSubmittingTrades();

        // THEN: the trade is rejected
        $this->thenTheResponseFails();
    }
);
