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

$spxCallOpen = [
    'trade_number' => '001733',
    'transaction_date' => '2022-05-16',
    'security_number' => '7653ZG',
    'symbol' => 'SPX',
    'description' => "CALL-100 SPX'22 JN@4245",
    'trade_action' => 'BUY',
    'position_effect' => 'OPEN',
    'trade_quantity' => 1,
    'unit_type' => 'CONTRACTS',
    'unit_price' => '21',
    'commission' => '9.99',
    'us_tax' => '0.02',
    'expiration_date' => '2022-06-10',
];

it(
    'imports multiple trades successfully',
    function() use ($spxCallOpen) {

        // GIVEN: first trade
        $trade1 = $spxCallOpen;

        // GIVEN: second trade
        $trade2 = [
            'trade_number' => '333499',
            'transaction_date' => '2022-05-23',
            'security_number' => '151447',
            'symbol' => 'CVE',
            'description' => "CENOVUS ENERGY INC",
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'trade_quantity' => 200,
            'unit_type' => 'SHARES',
            'unit_price' => '21.94',
            'commission' => '12.40',
            'us_tax' => '0.49',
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

        // THEN: verify database contains both trades
        $this->thenTheDatabaseContainsTrades([
            [
                'trade_number' => '001733',
                'transaction_date' => '2022-05-16',
                'security_number' => '7653ZG',
                'symbol' => 'SPX',
                'trade_action' => 'BUY',
                'position_effect' => 'OPEN',
                'trade_quantity' => 1,
                'unit_type' => 'CONTRACTS',
                'unit_price_amount' => '21',
                'unit_price_currency' => 'USD',
                'commission_amount' => '9.99',
                'commission_currency' => 'USD',
                'us_tax_amount' => '0.02',
                'us_tax_currency' => 'USD',
            ],
            [
                'trade_number' => '333499',
                'transaction_date' => '2022-05-23',
                'security_number' => '151447',
                'symbol' => 'CVE',
                'trade_action' => 'BUY',
                'position_effect' => 'OPEN',
                'trade_quantity' => 200,
                'unit_type' => 'SHARES',
                'unit_price_amount' => '21.94',
                'unit_price_currency' => 'USD',
                'commission_amount' => '12.40',
                'commission_currency' => 'USD',
                'us_tax_amount' => '0.49',
                'us_tax_currency' => 'USD',
            ],
        ]);

        $this->thenTheDatabaseContainsSecurities([
            ['canonical_description' => 'CALL-100 SPX\'22 JN@4245'],
            ['canonical_description' => 'CENOVUS ENERGY INC'],
        ]);

        $this->thenTheDatabaseContainsPositions([
            [
                'security_number' => '7653ZG',
                'symbol' => 'SPX',
                'position_quantity' => 1,
                'unit_type' => 'CONTRACTS',
                'total_cost_amount' => '2110.01', // 21 * 1 * 100 + 9.99 + 0.02
                'total_cost_currency' => 'USD',
                'expiration_date' => '2022-06-10',
            ],
            [
                'security_number' => '151447',
                'symbol' => 'CVE',
                'position_quantity' => 200,
                'unit_type' => 'SHARES',
                'total_cost_amount' => '4400.89',   // 200 * 21.94 + 12.40 + 0.49
                'total_cost_currency' => 'USD',
            ],
        ]);

        $this->thenTheDatabaseContainsEvents([
            ['aggregate_type' => 'trade'],
        ]);
    }
);

it('fails when inserting duplicate trade number', function() {

    // GIVEN: first trade
    $trade1 = [
        'trade_number' => '001733',
        'transaction_date' => '2022-05-16',
        'security_number' => '7653ZG',
        'symbol' => 'SPX',
        'description' => "CALL-100 SPX'22 JN@4245",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 1,
        'unit_type' => 'CONTRACTS',
        'unit_price' => '21',
        'commission' => '9.99',
        'us_tax' => '0.00',
        'expiration_date' => '2022-06-10',
    ];

    // GIVEN: second trade with same trade number as first
    $trade2 = [
        'trade_number' => '001733', // duplicate trade number
        'transaction_date' => '2022-05-23',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 200,
        'unit_type' => 'SHARES',
        'unit_price' => '21.94',
        'commission' => '1.99',
        'us_tax' => '0.50',
        'expiration_date' => null,
    ];

    // WHEN & THEN: submit first trade
    $this->givenTradeData($trade1);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('First trade failed: ' . $trade1['symbol']);

    // WHEN & THEN: submit second trade (duplicate)
    $this->givenTradeData($trade2);
    $this->whenSubmittingTrades();
    $this->thenTheResponseFails(422, 'Duplicate trade number should fail: ' . $trade2['symbol']);
    $this->response->assertJsonStructure(['error']);

    // THEN: verify database contains only the first trade
    $this->thenTheDatabaseContainsTrades([
        [
            'trade_number' => '001733',
            'transaction_date' => '2022-05-16',
            'security_number' => '7653ZG',
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'trade_quantity' => 1,
            'unit_type' => 'CONTRACTS',
            'unit_price_amount' => '21',
            'unit_price_currency' => 'USD',
            'commission_amount' => '9.99',
            'commission_currency' => 'USD',
            'us_tax_amount' => '0.00',
            'us_tax_currency' => 'USD',
        ],
    ]);

    $this->thenTheDatabaseDoesNotContainTrades([
        [
            'trade_number' => '001733',
            'security_number' => '151447',
        ]
    ]);
});

it('creates realized gain when closing position', function() {

    // GIVEN: opening trade
    $openingTrade = [
        'trade_number' => '001733',
        'transaction_date' => '2022-05-16',
        'security_number' => '7653ZG',
        'symbol' => 'SPX',
        'description' => "CALL-100 SPX'22 JN@4245",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 1,
        'unit_type' => 'CONTRACTS',
        'unit_price' => '21.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => '2022-06-10',
    ];

    // GIVEN: closing trade
    $closingTrade = [
        'trade_number' => '002451',
        'transaction_date' => '2022-05-20',
        'security_number' => '7653ZG',
        'symbol' => 'SPX',
        'description' => "CALL-100 SPX'22 JN@4245",
        'trade_action' => 'SELL',
        'position_effect' => 'CLOSE',
        'trade_quantity' => 1,
        'unit_type' => 'CONTRACTS',
        'unit_price' => '35.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => '2022-06-10',
    ];

    // WHEN & THEN: submit opening trade
    $this->givenTradeData($openingTrade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Opening trade failed: ' . $openingTrade['symbol']);

    // WHEN & THEN: submit closing trade
    $this->givenTradeData($closingTrade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Closing trade failed: ' . $closingTrade['symbol']);

    // THEN: verify realized gain is recorded
    $this->thenTheDatabaseContainsRealizedGains([
        [
            'realization_source_type'  => 'TRADE',
            'realization_source_reference' => '002451',
            'security_number' => '7653ZG',
            'position_type' => 'LONG',
            'base_quantity' => 1,
            'trade_quantity' => 1,
            'unit_type' => 'CONTRACTS',
            'cost_amount' => '2110.01',     // 21.00 * 100 + 9.99 + 0.02
            'cost_currency' => 'USD',
            'proceeds_amount' => '3489.99', // 35.00 * 100 - 9.99 - 0.02
            'proceeds_currency' => 'USD',
        ],
    ]);

    // THEN: verify position is closed
    $this->thenTheDatabaseContainsPositions([
        [
            'security_number' => '7653ZG',
            'position_quantity' => 0,
            'total_cost_currency' => 'USD',
        ],
    ]);
});

it('accumulates proceeds when partially selling a long position', function() {

    // GIVEN: opening purchase
    $openingTrade = [
        'trade_number' => '004201',
        'transaction_date' => '2022-05-16',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 100,
        'unit_type' => 'SHARES',
        'unit_price' => '10.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => null,
        // cost => 100 x 10 + 9.99 + 0.02 = 1010.01
    ];

    // GIVEN: partial sale on the same security
    $partialSale = [
        'trade_number' => '004202',
        'transaction_date' => '2022-05-20',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'SELL',
        'position_effect' => 'CLOSE',
        'trade_quantity' => 40,
        'unit_type' => 'SHARES',
        'unit_price' => '12.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => null,
        // proceeds => 40 x 12 - 9.99 - 0.02 = 469.99
    ];

    // WHEN & THEN: submit opening trade
    $this->givenTradeData($openingTrade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Opening trade failed: ' . $openingTrade['symbol']);

    // WHEN & THEN: submit partial sale
    $this->givenTradeData($partialSale);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Partial sale failed: ' . $partialSale['symbol']);

    // THEN: remaining quantity, original cost and sale proceeds are persisted
    $this->thenTheDatabaseContainsPositions([
        [
            'security_number' => '151447',
            'position_quantity' => 60,
            'total_cost_amount' => '1010.01',     // 100 * 10.00 + 9.99 + 0.02
            'total_cost_currency' => 'USD',
            'total_proceeds_amount' => '469.99',  // 40 * 12.00 - 9.99 - 0.02
            'total_proceeds_currency' => 'USD',
            'remaining_basis_amount' => '606.01', // 1010.01 - 1010.01 × 40 ÷ 100 (404.00)
            'remaining_basis_currency' => 'USD',
        ],
    ]);
});

it('accumulates proceeds when adding to a short position', function() {

    // GIVEN: opening short sale
    $openingTrade = [
        'trade_number' => '004101',
        'transaction_date' => '2022-05-16',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'SELL',
        'position_effect' => 'OPEN',
        'trade_quantity' => 100,
        'unit_type' => 'SHARES',
        'unit_price' => '10.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => null,
        // proceeds => 100 * 10.00 - 9.99 - 0.02 = 989.99
    ];

    // GIVEN: additional short sale on the same security
    $additionalTrade = [
        'trade_number' => '004102',
        'transaction_date' => '2022-05-20',
        'security_number' => '151447',
        'symbol' => 'CVE',
        'description' => "CENOVUS ENERGY INC",
        'trade_action' => 'SELL',
        'position_effect' => 'OPEN',
        'trade_quantity' => 50,
        'unit_type' => 'SHARES',
        'unit_price' => '12.00',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => null,
        // proceeds => 50 * 12 - 9.99 - 0.02 = 589.99
    ];

    // WHEN & THEN: submit opening trade
    $this->givenTradeData($openingTrade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Opening trade failed: ' . $openingTrade['symbol']);

    // WHEN & THEN: submit additional trade
    $this->givenTradeData($additionalTrade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Additional trade failed: ' . $additionalTrade['symbol']);

    // THEN: proceeds from both sales are persisted
    $this->thenTheDatabaseContainsPositions([
        [
            'security_number' => '151447',
            'position_quantity' => 150,
            'total_proceeds_amount' => '1579.98',  // 989.99 + 589.99
            'total_proceeds_currency' => 'USD',
            'remaining_basis_amount' => '1579.98', // 989.99 + 589.99
            'remaining_basis_currency' => 'USD',
        ],
    ]);
});

it('stores event payloads', function() {

    // GIVEN: a trade
    $trade = [
        'trade_number' => '001733',
        'transaction_date' => '2022-05-16',
        'security_number' => '7653ZG',
        'symbol' => 'SPX',
        'description' => "CALL-100 SPX'22 JN@4245",
        'trade_action' => 'BUY',
        'position_effect' => 'OPEN',
        'trade_quantity' => 1,
        'unit_type' => 'CONTRACTS',
        'unit_price' => '21',
        'commission' => '9.99',
        'us_tax' => '0.02',
        'expiration_date' => '2022-06-10',
    ];

    // WHEN & THEN: submit the trade
    $this->givenTradeData($trade);
    $this->whenSubmittingTrades();
    $this->thenTheResponseIsSuccessful('Trade failed: ' . $trade['symbol']);

    // THEN: each event is stored with its payload
    $this->thenTheDatabaseContainsEvents([
        [
            'aggregate_type' => 'trade',
            'payload->trade_number' => '001733',
            'payload->security_number' => '7653ZG',
        ],
        [
            'aggregate_type' => 'security',
            'payload->security_number' => '7653ZG',
            'payload->trade_number' => '001733',
        ],
        [
            'aggregate_type' => 'position',
            'payload->security_number' => '7653ZG',
            'payload->trade_number' => '001733',
        ],
    ]);
});

it(
    'rejects a trade with an invalid trade field',
    function () use ($spxCallOpen) {

        // GIVEN: a trade with a non-numeric quantity
        $this->givenTradeData([...$spxCallOpen, 'trade_quantity' => 'abc']);

        // WHEN: the trade is submitted
        $this->whenSubmittingTrades();

        // THEN: it is rejected
        $this->thenTheResponseFails();
    }
);

it(
    'rejects a trade with a missing security field',
    function () use ($spxCallOpen) {

        // GIVEN: a trade without a symbol
        $trade = $spxCallOpen;
        unset($trade['symbol']);
        $this->givenTradeData($trade);

        // WHEN: the trade is submitted
        $this->whenSubmittingTrades();

        // THEN: it is rejected
        $this->thenTheResponseFails();
    }
);

it(
    'returns the confirmation for an imported trade',
    function () use ($spxCallOpen) {

        // GIVEN: a valid trade
        $this->givenTradeData($spxCallOpen);

        // WHEN: the trade is submitted
        $this->whenSubmittingTrades();

        // THEN: the response confirms it
        $this->thenTheResponseIsSuccessful();
        $this->response
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('confirmation.trade_number', '001733')
            ->assertJsonPath('confirmation.security_number', '7653ZG')
            ->assertJsonPath('confirmation.symbol', 'SPX')
            ->assertJsonPath('confirmation.description', "CALL-100 SPX'22 JN@4245")
            ->assertJsonPath('confirmation.transaction_date', '2022-05-16');
    }
);
