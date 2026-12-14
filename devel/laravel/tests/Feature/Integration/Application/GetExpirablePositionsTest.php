<?php

namespace Tests\Feature\Integration\Application;

use Illuminate\Foundation\Testing\RefreshDatabase;

use Tests\Support\{
    ConfirmationsApiGivenWhenThen,
};

use App\Application\{
    Reports\GetExpirablePositions,
};

use App\Domain\{
    Position\Active\Model\Position,
};

use App\Foundation\{
    Date,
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
    'returns the positions that are expirable as of a date',
    function () use ($btoCall) {

        // GIVEN: an open option position that expires on 2026-01-15
        $this->givenTradeData(
            [
                ...$btoCall,
                'expiration_date' => '2026-01-15'
            ]
        );
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: expirable positions are requested as of 2026-01-31
        $result = app(GetExpirablePositions::class)
            ->handle(Date::fromString('2026-01-31'));

        // THEN: the position comes back as a Position
        expect($result)->toBeSuccessfulResult();
        expect($result->getValue())
            ->toHaveCount(1)
            ->each->toBeInstanceOf(Position::class);
    }
);
