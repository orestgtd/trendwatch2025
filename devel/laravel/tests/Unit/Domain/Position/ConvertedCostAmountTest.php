<?php

namespace Tests\Unit\Domain\Position;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\Money\Money,
    Confirmation\ValueObjects\CostAmount,
    Position\Active\ValueObjects\ActivePositionQuantity,
    Position\Active\ValueObjects\PositionQuantity,
    Position\Active\ValueObjects\RemainingCostAmount,
    Security\ValueObjects\Description,
};

use Tests\Support\Builders\PositionBuilder;

it('transfers the remaining cost to the new security on a conversion', function () {

   // Given a long position of 130 shares
    $position = PositionBuilder::LongShares()
        ->withSecurityNumber('55485N')
        ->withQuantity(130)
        ->withTotalCost('3222.89')
        ->build();

    // When it is converted 1-for-5 to a new security
    $converted = $position->toConverted(
        SecurityNumber::fromString('55485P'),
        Description::fromString('PROSHS ULTRA SHRT QQQ-NEW'),
        ActivePositionQuantity::tryFrom(26)->getValue(),
    )->getValue();

    // Then the old position is emptied without realizing anything
    $outgoing = $converted->getPosition();
    expect($outgoing->getPositionQuantity())->toEqual(PositionQuantity::fromInt(0))
        ->and($outgoing->getRemainingBasis())->toBeMonetary(Money::class, '0.00', 'USD')
        ->and($outgoing->getTotalCost())->toBeMonetary(CostAmount::class, '3222.89', 'USD');

    // And the new position carries the transferred cost
    $incoming = $converted->getIncoming();
    expect($incoming->getSecurityNumber())->toEqual(SecurityNumber::fromString('55485P'))
        ->and($incoming->getPositionQuantity())->toEqual(PositionQuantity::fromInt(26))
        ->and($incoming->getTotalCost())->toBeMonetary(CostAmount::class, '3222.89', 'USD')
        ->and($incoming->getRemainingBasis())->toBeMonetary(Money::class, '3222.89', 'USD');

    // And the whole remaining cost is transferred
    expect($converted->getTransferred())->toBeMonetary(RemainingCostAmount::class, '3222.89', 'USD');
});

it('does not convert a short position yet', function () {

    // Given a short position of 130 shares
    $position = PositionBuilder::ShortShares()
        ->withSecurityNumber('55485N')
        ->withQuantity(130)
        ->withTotalProceeds('3222.89')
        ->build();

    // When it is converted
    $error = $position->toConverted(
        SecurityNumber::fromString('55485P'),
        Description::fromString('PROSHS ULTRA SHRT QQQ-NEW'),
        ActivePositionQuantity::tryFrom(26)->getValue(),
    )->match(
        fn () => null,
        fn (string $error) => $error,
    );

    // Then the conversion is refused
    expect($error)->toBe('Security 55485N: Converting a short position is not supported yet.');
});
