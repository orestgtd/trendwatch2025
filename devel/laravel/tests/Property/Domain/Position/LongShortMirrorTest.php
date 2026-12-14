<?php

namespace Tests\Property\Domain\Position;

use App\Domain\{
    Position\Active\Model\Position,
};

use Eris\{
    Generators,
    TestTrait,
};

use Tests\{
    Support\Builders\ConfirmationBuilder,
    TestCase,
};

pest()
    ->extend(TestCase::class)
    ->use(TestTrait::class);

it('keeps long and short quantities in step for mirrored trades', function () {

    $this->forAll(
        Generators::choose(1, 100),                 // opening quantity
        Generators::seq(Generators::tuple(
            Generators::bool(),                     // true = increase, false = decrease
            Generators::choose(1, 100),             // trade quantity
        )),

    )->then(function (int $openingQuantity, array $steps) {

        $long = Position::open(
            ConfirmationBuilder::buyToOpenShares()->withQuantity($openingQuantity)->build()
        )->getValue()->getPosition();

        $short = Position::open(
            ConfirmationBuilder::sellToOpenShares()->withQuantity($openingQuantity)->build()
        )->getValue()->getPosition();

        $held = $openingQuantity;

        foreach ($steps as [$increase, $quantity]) {
            if (! $increase) {
                $quantity = min($quantity, $held);
                if ($quantity === 0) {
                    continue;
                }
            }

            [$longTrade, $shortTrade] = $increase
                ? [ConfirmationBuilder::buyToOpenShares(), ConfirmationBuilder::sellToOpenShares()]
                : [ConfirmationBuilder::sellToCloseShares(), ConfirmationBuilder::buyToCloseShares()];

            $longResult = $long->apply($longTrade->withQuantity($quantity)->build());
            $shortResult = $short->apply($shortTrade->withQuantity($quantity)->build());

            $held += $increase ? $quantity : -$quantity;

            // Expect successful results.
            expect($longResult)->toBeSuccessfulResult();
            expect($shortResult)->toBeSuccessfulResult();

            // Expect long and short quantities to mirror each other.
            expect($short->getPositionQuantity())->toEqual($long->getPositionQuantity());

            // Expect both quantities to match the expected holding.
            expect($long->getPositionQuantity()->toInt())->toBe($held);
            expect($short->getPositionQuantity()->toInt())->toBe($held);
        }
    });
});
