<?php

namespace Tests\Property\Domain\ValueObjects;

use App\Domain\{
    Position\Active\ValueObjects\BaseQuantity,
};

use Eris\{
    Generators,
    TestTrait,
};

uses(TestTrait::class);

it('accepts any non-negative base quantity', function () {
    $this->forAll(Generators::nat())
        ->then(function (int $value) {
            $result = BaseQuantity::tryFrom($value);
            expect($result)->toBeSuccessfulResult();
            expect($result->getValue()->toInt())->toBe($value);
        });
});

it('rejects any negative base quantity', function () {
    $this->forAll(Generators::neg())
        ->then(function (int $value) {
            expect(BaseQuantity::tryFrom($value))->toBeFailureResult();
        });
});

it('accepts zero as a base quantity', function () {
    $result = BaseQuantity::tryFrom(0);

    expect($result)->toBeSuccessfulResult();
    expect($result->getValue()->toInt())->toBe(0);
});

it('rejects minus one as a base quantity', function () {
    expect(BaseQuantity::tryFrom(-1))->toBeFailureResult();
});
