<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ConfirmationsApiGivenWhenThen;

use App\Foundation\{
    Result,
};

uses(ConfirmationsApiGivenWhenThen::class);
uses(RefreshDatabase::class);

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

$cveSharesOpen = [
    ...$spxCallOpen,
    'security_number' => '151447',
    'symbol' => 'CVE',
    'description' => 'CENOVUS ENERGY INC',
    'unit_type' => 'SHARES',
    'expiration_date' => null,
];

it(
    'returns an empty list when there are no positions',
    function () {

        $response = $this->get('/api/beta/positions');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'security_number', 'position_type', 'position_quantity', 'total_cost', 'total_proceeds']
                ],
                'count'
            ]);
    }
);

it(
    'returns a list of positions',
    function () use ($spxCallOpen) {

        // GIVEN: an open position
        $this->givenTradeData($spxCallOpen);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: positions are listed
        $response = $this->get('/api/beta/positions');

        // THEN: the position is returned with its values
        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'security_number',
                        'symbol',
                        'position_type',
                        'quantity',
                        'cost',
                        'proceeds',
                        'expiration_date',
                    ],
                ],
                'count'
            ])
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.security_number', '7653ZG')
            ->assertJsonPath('data.0.symbol', 'SPX')
            ->assertJsonPath('data.0.position_type', 'LONG')
            ->assertJsonPath('data.0.quantity', '1')
            ->assertJsonPath('data.0.cost', 'USD 2110.01')
            ->assertJsonPath('data.0.proceeds', 'USD 0.00')
            ->assertJsonPath('data.0.expiration_date', '2022-06-10');
    }
);

it(
    'excludes closed positions',
    function () use ($spxCallOpen) {

        // GIVEN: a position opened and then fully closed
        $open = $spxCallOpen;
        $close = [
            ...$open,
            'trade_number' => '001734',
            'transaction_date' => '2022-05-17',
            'trade_action' => 'SELL',
            'position_effect' => 'CLOSE',
        ];

        foreach ([$open, $close] as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful('Trade failed: ' . $trade['trade_number']);
        }

        // WHEN: listing positions
        // THEN: the closed position is not listed
        $this->getJson('/api/beta/positions')
            ->assertOk()
            ->assertJsonPath('count', 0);
    }
);

it(
    'accumulates cost across trades on the same position',
    function () use ($spxCallOpen) {

        // GIVEN: two opening trades for the same security
        $first = $spxCallOpen;
        $second = [
            ...$first,
            'trade_number' => '001734',
            'transaction_date' => '2022-05-17',
        ];

        foreach ([$first, $second] as $trade) {
            $this->givenTradeData($trade);
            $this->whenSubmittingTrades();
            $this->thenTheResponseIsSuccessful();
        }

        // WHEN: listing positions
        // THEN: the position holds both contracts at their combined cost
        $this->getJson('/api/beta/positions')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.quantity', '2')
            ->assertJsonPath('data.0.cost', 'USD 4220.02');
    }
);

it(
    'returns a position without an expiration date',
    function () use ($cveSharesOpen) {

        // GIVEN: an open share position
        $sharesOpen = $cveSharesOpen;

        $this->givenTradeData($sharesOpen);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: positions are listed
        // THEN: the position has no expiration
        $this->getJson('/api/beta/positions')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.expiration_date', '');
    }
);

it(
    'reports an error when positions cannot be listed',
    function () {
        givenActivePositionsHandles(Result::failure('Something went wrong'));

        $this->getJson('/api/beta/positions')
            ->assertStatus(500)
            ->assertJsonPath('error', 'Something went wrong');
    }
);
