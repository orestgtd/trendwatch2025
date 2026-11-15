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

$cveBuy = [
    'trade_number' => '001733',
    'transaction_date' => '2022-05-23',
    'security_number' => '151447',
    'symbol' => 'CVE',
    'description' => 'CANONICAL DESC',
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 100,
    'unit_type' => 'SHARES',
    'unit_price' => '21.94',
    'commission' => '4.99',
    'us_tax' => '0.00',
    'expiration_date' => null,
];

it(
    'records variations successfully',
    function() use ($cveBuy) {

        // GIVEN: first trade
        $trade1 = [
            ...$cveBuy,
            'trade_number' => '001733',
            'transaction_date' => '2022-05-23',
            'description' => 'CANONICAL DESCRIPTION',
        ];

        // GIVEN: second trade
        $trade2 = [
            ...$cveBuy,
            'trade_number' => '333499',
            'transaction_date' => '2022-05-30',
            'description' => 'VARIATION 1',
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
                'canonical_description' => 'CANONICAL DESCRIPTION',
                'unit_type' => 'SHARES',
            ],
            [
                'variations' => json_encode(['VARIATION 1']),
                'unit_type' => 'SHARES',
            ],
        ]);
    }
);

it(
    'accumulates variations across trades',
    function () use ($cveBuy) {

        // GIVEN: three trades for the same security, each with a different description

        $trade1 = [
            ...$cveBuy,
            'description' => 'CANONICAL DESC',
        ];

        $trade2 = [
            ...$cveBuy,
            'trade_number' => '333499',
            'transaction_date' => '2022-05-30',
            'description' => 'CENOVUS VARIATION 1',
        ];

        $trade3 = [
            ...$cveBuy,
            'trade_number' => '412007',
            'transaction_date' => '2022-06-06',
            'description' => 'CENOVUS VARIATION 2',
        ];

        // WHEN & THEN: submit each trade in order
        foreach ([$trade1, $trade2, $trade3] as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful();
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
    function () use ($cveBuy) {

        // GIVEN: two trades for the same security with the same description

        $trade1 = [
            ...$cveBuy,
            'description' => 'CANONICAL DESC',
        ];

        $trade2 = [
            ...$cveBuy,
            'trade_number' => '333499',
            'transaction_date' => '2022-05-30',
            'description' => 'CANONICAL DESC',
        ];

        // WHEN & THEN: submit each trade in order
        foreach ([$trade1, $trade2] as $trade) {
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

it(
    'does not record a variation twice',
    function () use ($cveBuy) {

        // GIVEN: a canonical description, two variations, then the first variation again

        $trade1 = [
            ...$cveBuy,
            'description' => 'CANONICAL DESC',
        ];

        $trade2 = [
            ...$cveBuy,
            'trade_number' => '333499',
            'transaction_date' => '2022-05-30',
            'description' => 'VARIATION 1',
        ];

        $trade3 = [
            ...$cveBuy,
            'trade_number' => '412007',
            'transaction_date' => '2022-06-06',
            'description' => 'VARIATION 2',
        ];

        $trade4 = [
            ...$cveBuy,
            'trade_number' => '412008',
            'transaction_date' => '2022-06-13',
            'description' => 'VARIATION 1',
        ];

        // WHEN & THEN: submit each trade in order
        foreach ([$trade1, $trade2, $trade3, $trade4] as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful();
        }

        // THEN: each variation is recorded once, in first-seen order
        $this->thenTheDatabaseContainsSecurities([
            [
                'canonical_description' => 'CANONICAL DESC',
                'variations' => json_encode(['VARIATION 1', 'VARIATION 2']),
            ],
        ]);
    }
);
