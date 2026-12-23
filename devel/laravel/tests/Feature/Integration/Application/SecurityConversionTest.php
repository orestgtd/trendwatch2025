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

it(
    'sells part of the converted position at the transferred cost',
    function () {

        // GIVEN: 130 shares of the old security, converted 1-for-5 into 26 of the new one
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

        // WHEN: one share of the new security is sold
        $this->givenTradeData([
            'trade_number' => '009492',
            'transaction_date' => '2024-12-06',
            'security_number' => '55485P',
            'symbol' => 'SQQQ',
            'description' => 'PROSHS ULTRA SHRT QQQ-NEW',
            'trade_action' => 'SELL',
            'position_effect' => 'CLOSE',
            'trade_quantity' => 1,
            'unit_type' => 'SHARES',
            'unit_price' => '29.8601',
            'commission' => '9.99',
            'us_tax' => '0.01',
            'expiration_date' => null,
        ]);
        $this->whenSubmittingTrades();
        $this->thenTheResponseIsSuccessful();

        // THEN one twenty-sixth of the transferred cost is realized and the rest remains
        $this->thenTheDatabaseContainsPositions([
            ['security_number' => '55485P', 'position_type' => 'LONG', 'position_quantity' => 25, 'remaining_basis_amount' => '3098.93'],
        ]);

        // And the realized gain uses the transferred cost: 123.96 against 19.86, a loss of 104.10
        $this->thenTheDatabaseContainsRealizedGains([
            [
                'security_number' => '55485P',
                'realization_source_reference' => '009492',
                'base_quantity' => 26,
                'trade_quantity' => 1,
                'cost_amount' => '123.96',
                'proceeds_amount' => '19.86',
            ],
        ]);
    }
);
