<?php

namespace Tests\Property\Domain\ValueObjects;

use App\Domain\{
    Position\Active\ValueObjects\PositionQuantity,
};

use Eris\{
    Generators,
    TestTrait,
};

uses(TestTrait::class);

it('accepts any non-negative position quantity', function () {
    $this->forAll(Generators::nat())
        ->then(function (int $value) {
            $result = PositionQuantity::tryFrom($value);
            expect($result)->toBeSuccessfulResult();
            expect($result->getValue()->toInt())->toBe($value);
        });
});

it('rejects any negative position quantity', function () {
    $this->forAll(Generators::neg())
        ->then(function (int $value) {
            expect(PositionQuantity::tryFrom($value))->toBeFailureResult();
        });
});

it('accepts zero as a position quantity', function () {
    $result = PositionQuantity::tryFrom(0);

    expect($result)->toBeSuccessfulResult();
    expect($result->getValue()->toInt())->toBe(0);
});

it('rejects minus one as a position quantity', function () {
    expect(PositionQuantity::tryFrom(-1))->toBeFailureResult();
});
