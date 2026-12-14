<?php

namespace Tests\Unit\Domain\Position;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\Model\Basis\CostBase,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingCostAmount,
    Services\DomainServices,
};

use App\Infrastructure\{
    Laravel\BrickMoney\BrickMoneyCalculator,
};

beforeEach(function () {
    DomainServices::setMoneyCalculator(new BrickMoneyCalculator());
});

it('keeps the whole cost remaining when opened', function () {
    $basis = CostBase::create(
        BaseQuantity::fromInt(100),
        CostAmount::tryFrom('1000.00')->getValue(),
    );

    expect($basis->getRemainingCost())
        ->toBeMonetary(RemainingCostAmount::class, '1000.00', 'USD');
});

it('adds a purchase to the remaining cost', function () {
    $basis = CostBase::create(
        BaseQuantity::fromInt(100),
        CostAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->addPurchase(
        TradeQuantity::fromInt(100),
        CostAmount::tryFrom('1200.00')->getValue(),
    );

    expect($basis->getRemainingCost())
        ->toBeMonetary(RemainingCostAmount::class, '2200.00', 'USD');
});

it('reduces the remaining cost by its share of a sale', function () {
    $basis = CostBase::create(
        BaseQuantity::fromInt(100),
        CostAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->addSale(
        TradeQuantity::fromInt(25),
        ProceedsAmount::tryFrom('1494.00')->getValue(),
    );

    expect($basis->getRemainingCost())
        ->toBeMonetary(RemainingCostAmount::class, '750.00', 'USD');
});

it('has no remaining cost once retired', function () {
    $basis = CostBase::create(
        BaseQuantity::fromInt(100),
        CostAmount::tryFrom('1000.00')->getValue(),
    );

    $basis->retire();

    expect($basis->getRemainingCost())
        ->toBeMonetary(RemainingCostAmount::class, '0.00', 'USD');
});

it('realizes its share of the remaining cost on a sale', function () {
    $basis = CostBase::create(
        BaseQuantity::fromInt(100),
        CostAmount::tryFrom('1000.00')->getValue(),
    );

    $realizedCost = $basis->addSale(
        TradeQuantity::fromInt(25),
        ProceedsAmount::tryFrom('1494.00')->getValue(),
    );

    expect($realizedCost)->toBeMonetary(CostAmount::class, '250.00', 'USD');
});
