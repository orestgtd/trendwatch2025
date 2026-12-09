<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ConfirmationsApiGivenWhenThen;

use App\Foundation\{
    Result,
};

uses(RefreshDatabase::class);
uses(ConfirmationsApiGivenWhenThen::class);

$btoCall = [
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

it('returns an empty list when there are no realized gains', function () {
    $response = $this->get('/api/beta/realized_gains');

    $response
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'security_number',
                    'realization_date',
                    'trade_number',
                    'base_quantity',
                    'trade_quantity',
                    'unit_type',
                    'cost',
                    'proceeds',
                ],
            ],
            'count',
        ]);
});

it('returns a list of realized gains', function () use ($btoCall) {

    // GIVEN: a position opened and then closed, realizing a gain
    $open = [
        ...$btoCall,
        'transaction_date' => '2022-05-16',
        'unit_price' => '21',
    ];

    $close = [
        ...$open,
        'trade_number' => '001734',
        'transaction_date' => '2022-05-17',
        'trade_action' => 'SELL',
        'position_effect' => 'CLOSE',
        'unit_price' => '25',
    ];

    foreach ([$open, $close] as $trade) {
        $this->givenTradeData($trade);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();
    }

    // WHEN: realized gains are listed
    $response = $this->get('/api/beta/realized_gains');

    // THEN: the realized gain is returned with its values
    $response
        ->assertStatus(200)
        ->assertJsonPath('count', 1)
        ->assertJsonPath('data.0.security_number', '7653ZG')
        ->assertJsonPath('data.0.realization_date', '2022-05-17')
        ->assertJsonPath('data.0.position_type', 'LONG')
        ->assertJsonPath('data.0.base_quantity', '1')
        ->assertJsonPath('data.0.trade_quantity', '1')
        ->assertJsonPath('data.0.unit_type', 'CONTRACTS')
        ->assertJsonPath('data.0.cost', 'USD 2110.01')
        ->assertJsonPath('data.0.proceeds', 'USD 2489.99')
        ->assertJsonPath('data.0.gain_or_loss', 'USD 379.98')
        ->assertJsonPath('data.0.realization_source', 'TRADE 001734');
});

it('reports an error when realized gains cannot be listed', function () {
    givenRealizedGainsHandles(Result::failure('Something went wrong'));

    $this->getJson('/api/beta/realized_gains')
        ->assertStatus(500)
        ->assertJsonPath('error', 'Something went wrong');
});
