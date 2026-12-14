<?php

namespace Tests\Unit\Domain\Position\Expirable;

use Tests\{
    Support\Builders\ExpirablePositionBuilder,
};

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Values\ExpirationDate,
    Position\Expirable\Outcome\RetiredHolding,
    Position\Retired\Model\RetiredPosition,
    RealizedGain\Outcome\NewRealizedGainCreated,
    RealizedGain\ValueObjects\RealizationSourceType,
};

use App\Foundation\Date;

it('consumes all remaining quantity when position expires', function () {

    $expirationDate = Date::fromString('2026-01-15');

    // Given an expired long position with remaining quantity
    $expirable = ExpirablePositionBuilder::LongCall($expirationDate)
        ->withQuantity(5)
        ->withTotalCost('500.00')
        ->build();

    // When the position is expired
    $outcome = $expirable->retire();

    // Then the outcome should indicate position retired
    expect($outcome)->toBeInstanceOf(RetiredHolding::class);
    expect($outcome->getRetiredPosition())->toBeInstanceOf(RetiredPosition::class);

    // And a realized gain should be produced
    $realizedGainOutcome = $outcome->getRealizedGainOutcome();
    expect($realizedGainOutcome)->toBeInstanceOf(NewRealizedGainCreated::class);

    // And realization source type should be expiration
    $realizedGainBasis = $realizedGainOutcome->getRealizedGainBasis();
    $source = $realizedGainBasis->getRealizationSource();
    expect($source)->toBeRealizationSource(RealizationSourceType::EXPIRATION);

    // And realization reference should be expiration date of position
    $reference = $source->getReference();
    expect($reference)->toBeInstanceOf(ExpirationDate::class);
    expect($reference->toDate())->toEqual($expirationDate);
});

it('realizes the remaining cost of a partly closed long position', function () {

    // Given a long call, 5 of 10 contracts already sold:
    // total cost 1000.00, 500.00 of it already realized
    $expirable = ExpirablePositionBuilder::LongCall(Date::fromString('2026-01-15'))
        ->withQuantity(5)
        ->withTotalCost('1000.00')
        ->withTotalProceeds('800.00')
        ->withRemainingBasis('500.00')
        ->build();

    // When the position is expired
    $realizedGainBasis = $expirable->retire()
        ->getRealizedGainOutcome()
        ->getRealizedGainBasis();

    // Then only the remaining cost is realized, against no proceeds
    expect($realizedGainBasis->getCost())
        ->toBeMonetary(CostAmount::class, '500.00', 'USD');
    expect($realizedGainBasis->getProceeds())
        ->toBeMonetary(ProceedsAmount::class, '0.00', 'USD');
});

it('realizes the remaining proceeds of a partly closed short position', function () {

    // Given a short call, 5 of 10 contracts already covered:
    // total proceeds 1000.00, 500.00 of it already realized
    $expirable = ExpirablePositionBuilder::ShortCall(Date::fromString('2026-01-15'))
        ->withQuantity(5)
        ->withTotalProceeds('1000.00')
        ->withTotalCost('200.00')
        ->withRemainingBasis('500.00')
        ->build();

    // When the position is expired
    $realizedGainBasis = $expirable->retire()
        ->getRealizedGainOutcome()
        ->getRealizedGainBasis();

    // Then only the remaining proceeds are realized, at no cost
    expect($realizedGainBasis->getCost())
        ->toBeMonetary(CostAmount::class, '0.00', 'USD');
    expect($realizedGainBasis->getProceeds())
        ->toBeMonetary(ProceedsAmount::class, '500.00', 'USD');
});
