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

it('records variations successfully', function() {

    // GIVEN: first trade
    $trade1 = [
        'trade_number' => '001733',
        'transaction_date' => '2022-05-23',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 200,
        'unit_type' => 'SHARES',
        'unit_price' => '21.94',
        'commission' => '4.99',
        'us_tax' => '0.00',
        'expiration_date' => null,
    ];

    // GIVEN: second trade
    $trade2 = [
        'trade_number' => '333499',
        'transaction_date' => '2022-05-30',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INCORPORATED",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 100,
        'unit_type' => 'SHARES',
        'unit_price' => '25.00',
        'commission' => '1.99',
        'us_tax' => '0.80',
        'expiration_date' => null,
    ];

    // WHEN & THEN: submit first trade
    $this->givenTradeData($trade1);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('First trade failed: ' . $trade1['symbol']);

    // WHEN & THEN: submit second trade
    $this->givenTradeData($trade2);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Second trade failed: ' . $trade2['symbol']);

    $this->thenTheDatabaseContainsSecurities([
        [
            'canonical_description' => 'CENOVUS ENERGY INC',
            'unit_type' => 'SHARES',
        ],
        [
            'variations' => json_encode(['CENOVUS ENERGY INCORPORATED']),
            'unit_type' => 'SHARES',
        ],
    ]);
});

it(
    'accumulates variations across trades',
    function () {

        // GIVEN: three trades for the same security, each with a different description

        $baseTrade = [
            'security_number' => '151447',
            'symbol' => 'CVE',
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'unit_type' => 'SHARES',
            'commission' => '4.99',
            'us_tax' => '0.00',
            'expiration_date' => null,
        ];

        $trades = [
            [...$baseTrade, 'trade_number' => '001733', 'transaction_date' => '2022-05-23',
                'description' => 'CANONICAL DESC', 'trade_quantity' => 200, 'unit_price' => '21.94'],
            [...$baseTrade, 'trade_number' => '333499', 'transaction_date' => '2022-05-30',
                'description' => 'CENOVUS VARIATION 1', 'trade_quantity' => 100, 'unit_price' => '25.00'],
            [...$baseTrade, 'trade_number' => '412007', 'transaction_date' => '2022-06-06',
                'description' => 'CENOVUS VARIATION 2', 'trade_quantity' => 50, 'unit_price' => '26.10'],
        ];

        // WHEN & THEN: submit each trade in order
        foreach ($trades as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful('Trade failed: ' . $trade['trade_number']);
        }

        // THEN: the first description is canonical, the rest are variations in arrival order
        $this->thenTheDatabaseContainsSecurities([
            [
                'canonical_description' => 'CANONICAL DESC',
                'variations' => json_encode([
                    'CENOVUS VARIATION 1',
                    'CENOVUS VARIATION 2',
                ]),
                'unit_type' => 'SHARES',
            ],
        ]);

    }
);

it(
    'does not record the canonical description as a variation',
    function () {

        // GIVEN: two trades for the same security with the same description
        $baseTrade = [
            'security_number' => '151447',
            'symbol' => 'CVE',
            'description' => 'CANONICAL DESC',
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'unit_type' => 'SHARES',
            'unit_price' => '21.94',
            'commission' => '4.99',
            'us_tax' => '0.00',
            'expiration_date' => null,
        ];

        $trades = [
            [...$baseTrade, 'trade_number' => '001733', 'transaction_date' => '2022-05-23', 'trade_quantity' => 200],
            [...$baseTrade, 'trade_number' => '333499', 'transaction_date' => '2022-05-30', 'trade_quantity' => 100],
        ];

        // WHEN & THEN: submit each trade in order
        foreach ($trades as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful();
        }

        // THEN: the description stays canonical and no variation is recorded
        $this->thenTheDatabaseContainsSecurities([
            [
                'canonical_description' => 'CANONICAL DESC',
                'variations' => null,
            ],
        ]);
    }
);

