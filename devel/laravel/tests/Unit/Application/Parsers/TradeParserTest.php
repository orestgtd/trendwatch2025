<?php

namespace Tests\Unit\Application\Parsers;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Services\Parser\TradeParser,
};

$spxOpen = [
    'trade_number'     => '001733',
    'transaction_date' => '2026-01-01',
    'security_number'  => '7653ZG',
    'symbol'           => 'SPX',
    'description'      => "CALL-100 SPX'26 JAN@4245",
    'trade_action'     => 'BUY',
    'position_effect'  => 'OPEN',
    'trade_quantity'   => '5',
    'unit_type'        => 'CONTRACTS',
    'unit_price'       => '1.00',
    'commission'       => '9.99',
    'us_tax'           => '0.02',
    'expiration_date'  => '2026-01-15',
];

it(
    'rejects input missing a required field',
    function (string $missing) use ($spxOpen) {
        $input = $spxOpen;
        unset($input[$missing]);

        expect(new TradeParser())
            ->parse($input)
            ->toBeFailureResult();
    }
)->with([
    'trade_number',
    'transaction_date',
    'security_number',
    'symbol',
    'description',
    'trade_action',
    'position_effect',
    'trade_quantity',
    'unit_type',
    'unit_price',
    'commission',
    'us_tax',
]);

it(
    'accepts input without an expiration date',
    function () use ($spxOpen) {
        $input = $spxOpen;
        unset($input['expiration_date']);

        expect(new TradeParser())
            ->parse($input)
            ->toBeSuccessfulResult();
    }
);

it(
    'rejects a trade quantity that is not a positive integer',
    function (string $quantity) use ($spxOpen) {
        $input = $spxOpen;
        $input['trade_quantity'] = $quantity;

        expect(new TradeParser())
            ->parse($input)
            ->toBeFailureResult();
    }
)->with(['abc', '1.5', '', '0', '-5']);
