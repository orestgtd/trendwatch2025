<?php

namespace Tests\Feature\Integration\Application;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\{
    ConfirmationsApiGivenWhenThen,
    CorporateActionsApiGivenWhenThen,
    DatabaseHasGivenWhenThen,
};

uses(
    ConfirmationsApiGivenWhenThen::class,
    CorporateActionsApiGivenWhenThen::class,
    DatabaseHasGivenWhenThen::class,
    RefreshDatabase::class,
);

it(
    'moves a position to the new security on a reverse split',
    function () {

        // GIVEN: 130 shares of the old security, total cost 3,222.89
        $this->givenTradeData([
            'trade_number' => '385786',
            'transaction_date' => '2023-05-01',
            'security_number' => '55485N',
            'symbol' => 'SQQQ',
            'description' => 'PROSHS ULTRA SHRT QQQ-NEW',
            'trade_action' => 'BUY',
            'position_effect' => 'OPEN',
            'trade_quantity' => 130,
            'unit_type' => 'SHARES',
            'unit_price' => '24.79',
            'commission' => '0.19',
            'us_tax' => '0.00',
            'expiration_date' => null,
        ]);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // WHEN: a 1-for-5 reverse split into the new security
        $this->givenCorporateActionData([
            'action_date' => '2024-11-07',
            'action_type' => 'REVERSE_SPLIT',
            'symbol' => 'SQQQ',
            'from_security_number' => '55485N',
            'from_quantity' => 130,
            'to_security_number' => '55485P',
            'to_quantity' => 26,
            'to_description' => 'PROSHS ULTRA SHRT QQQ-NEW',
            'amount' => '3222.89',
        ]);
        $this->whenSubmittingCorporateActions();
        $this->thenTheResponseIsSuccessful();

        // THEN the old position is emptied and the new one holds the shares
        $this->thenTheDatabaseContainsPositions([
            ['security_number' => '55485N', 'position_quantity' => 0, 'remaining_basis_amount' => '0.00'],
            ['security_number' => '55485P', 'position_quantity' => 26, 'remaining_basis_amount' => '3222.89', 'remaining_basis_currency' => 'USD'],
        ]);

        $this->thenTheDatabaseDoesNotContainRealizedGains([
            ['security_number' => '55485N'],
            ['security_number' => '55485P'],
        ]);
    }
);
