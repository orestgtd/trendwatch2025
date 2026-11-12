<?php

namespace Tests\Unit\Application\Parsers;

use App\Application\{
    Procedures\ProcessTradeConfirmation\Services\Parser\SecurityParser,
};

function validSecurityInput(): array
{
    return [
        'security_number' => '7653ZG',
        'symbol'          => 'SPX',
        'description'     => "CALL-100 SPX'26 JAN@4245",
        'unit_type'       => 'CONTRACTS',
        'expiration_date' => '2026-01-15',
    ];
}

it('rejects input missing a required field', function (string $missing) {

    $input = validSecurityInput();
    unset($input[$missing]);

    expect(new SecurityParser())
        ->parse($input)
        ->toBeFailureResult();

})->with([
    'security_number',
    'symbol',
    'description',
    'unit_type'
]);

it('accepts input without an expiration date', function () {
    $input = validSecurityInput();
    unset($input['expiration_date']);

    expect(new SecurityParser())
        ->parse($input)
        ->toBeSuccessfulResult();
});
