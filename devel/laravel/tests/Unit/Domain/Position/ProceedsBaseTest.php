<?php

namespace Tests\Unit\Domain\Position;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\Model\Basis\ProceedsBase,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingProceedsAmount,
    Services\DomainServices,
};

use App\Infrastructure\{
    Laravel\BrickMoney\BrickMoneyCalculator,
};

beforeEach(function () {
    DomainServices::setMoneyCalculator(new BrickMoneyCalculator());
});

it('keeps the whole proceeds remaining when opened', function () {
    $basis = ProceedsBase::create(
        BaseQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1000.00')->getValue(),
    );

    expect($basis->getRemainingProceeds())
        ->toBeMonetary(RemainingProceedsAmount::class, '1000.00', 'USD');
});

it('adds a short sale to the remaining proceeds', function () {
    $basis = ProceedsBase::create(
        BaseQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->addShortSale(
        TradeQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1200.00')->getValue(),
    );

    expect($basis->getRemainingProceeds())
        ->toBeMonetary(RemainingProceedsAmount::class, '2200.00', 'USD');
});

it('reduces the remaining proceeds by its share of a short cover', function () {
    $basis = ProceedsBase::create(
        BaseQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->addShortCover(
        TradeQuantity::fromInt(25),
        CostAmount::tryFrom('506.00')->getValue(),
    );

    expect($basis->getRemainingProceeds())
        ->toBeMonetary(RemainingProceedsAmount::class, '750.00', 'USD');
});

it('has no remaining proceeds once retired', function () {
    $basis = ProceedsBase::create(
        BaseQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->retire();

    expect($basis->getRemainingProceeds())
        ->toBeMonetary(RemainingProceedsAmount::class, '0.00', 'USD');
});

it('realizes its share of the remaining proceeds on a short cover', function () {
    $basis = ProceedsBase::create(
        BaseQuantity::fromInt(100),
        ProceedsAmount::tryFrom('1000.00')->getValue(),
    );

    $realizedProceeds = $basis->addShortCover(
        TradeQuantity::fromInt(25),
        CostAmount::tryFrom('506.00')->getValue(),
    );

    expect($realizedProceeds)->toBeMonetary(ProceedsAmount::class, '250.00', 'USD');
});
