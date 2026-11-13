<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ConfirmationsApiGivenWhenThen;

uses(ConfirmationsApiGivenWhenThen::class);
uses(RefreshDatabase::class);

it('returns an empty list when there are no positions', function () {
    $response = $this->get('/api/beta/positions');

    $response
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'security_number', 'position_type', 'position_quantity', 'total_cost', 'total_proceeds']
            ],
            'count'
        ]);
});

it('returns a list of positions', function () {

    // GIVEN: an open position
    $this->givenTradeData([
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
    ]);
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
        ->assertJsonPath('data.0.position_type', 'LONG')
        ->assertJsonPath('data.0.quantity', '1')
        ->assertJsonPath('data.0.cost', 'USD 2110.01')
        ->assertJsonPath('data.0.expiration_date', '2022-06-10');
});
