<?php

namespace Tests\Property\Domain\Expiration;

use Eris\{
    Generators,
    TestTrait,
};

use App\Domain\{
    Security\Expiration\ExpirationRule,
};

use App\Foundation\{
    Date,
};

use DateTime;

uses(TestTrait::class);

it(
    'never expires a security without an expiration date, whatever the date',
    function () {
        $this->forAll(
            Generators::date(new DateTime('1970-01-01'), new DateTime('2199-12-31'))
        )->then(function (DateTime $asOf) {
            expect(
                ExpirationRule::neverExpires()
                    ->isExpiredAsOf(Date::fromString($asOf->format('Y-m-d')))
            )->toBeFalse();
        });
    }
);
