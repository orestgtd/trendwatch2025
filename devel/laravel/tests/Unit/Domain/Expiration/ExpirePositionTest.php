<?php

namespace Tests\Unit\Domain\Expiration;

use Tests\{
    Support\Builders\ExpirablePositionBuilder,
};

use App\Domain\{
    Expiration\ExpirePosition,
    Expiration\Outcome\PositionExpired,
    Kernel\Values\ExpirationDate,
    RealizedGain\Outcome\NewRealizedGainCreated,
    RealizedGain\ValueObjects\RealizationSourceType,
};
use App\Domain\Position\Model\ExpiredPosition;
use App\Foundation\Date;

it('consumes all remaining quantity when position expires', function () {

    $expirationDate = Date::fromString('2026-01-15');

    // Given an expired long position with remaining quantity
    $record = ExpirablePositionBuilder::LongCall($expirationDate)
        ->withQuantity(5)
        ->withTotalCost('500.00')
        ->build();

    // When the position is expired
    $outcome = ExpirePosition::from($record);

    // Then the outcome should indicate position expired
    expect($outcome)->toBeInstanceOf(PositionExpired::class);
    expect($outcome->getExpiredPosition())->toBeInstanceOf(ExpiredPosition::class);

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
