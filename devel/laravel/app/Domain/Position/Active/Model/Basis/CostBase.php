<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model\Basis;

use App\Domain\{
    Calculations\AddCost,
    Calculations\AddProceeds,
    Calculations\RealizedCost,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Kernel\Money\Money,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingCostAmount,
};

final class CostBase implements PositionBasis
{
    private BaseQuantity $baseQuantity;
    private CostAmount $totalCost;
    private ProceedsAmount $totalProceeds;
    private RemainingCostAmount $remainingCost;

    public function __construct(
        BaseQuantity $baseQuantity,
        CostAmount $totalCost,
    ) {
        $this->baseQuantity = $baseQuantity;
        $this->totalCost = $totalCost;
        $this->totalProceeds = ProceedsAmount::zero();
        $this->remainingCost = RemainingCostAmount::create(
            $totalCost->getAmount(),
            $totalCost->getCurrency()
        );
    }

    public static function create(
        BaseQuantity $baseQuantity,
        CostAmount $totalCost,
    ): self
    {
        return new self($baseQuantity, $totalCost);
    }

    public static function fromPersisted(
        BaseQuantity $baseQuantity,
        CostAmount $totalCost,
        ProceedsAmount $totalProceeds,
        RemainingCostAmount $remainingCost,
    ): self {
        $instance = new self($baseQuantity, $totalCost);
        $instance->totalProceeds = $totalProceeds;
        $instance->remainingCost = $remainingCost;

        return $instance;
    }

    public function addPurchase(TradeQuantity $change, CostAmount $tradeCost): self
    {
        $this->baseQuantity = BaseQuantity::fromInt(
            $this->baseQuantity->value()
            + $change->value()
        );

        $this->totalCost = AddCost::calculate($this->totalCost, $tradeCost);
        $this->remainingCost = $this->remainingCost->afterOpening($tradeCost);

        return $this;
    }

    public function addSale(TradeQuantity $tradeQuantity, ProceedsAmount $tradeProceeds): CostAmount
    {
        $realizedCost = RealizedCost::calculate(
            $this->remainingCost,
            $tradeQuantity,
            $this->baseQuantity
        );

        $this->remainingCost = $this->remainingCost
            ->afterClosing(
                $tradeQuantity,
                $this->baseQuantity
            );

        $this->baseQuantity = BaseQuantity::fromInt(
            $this->baseQuantity->value()
            - $tradeQuantity->value()
        );

        $this->totalProceeds = AddProceeds::calculate($this->totalProceeds, $tradeProceeds);

        return $realizedCost;
    }

    public function retire(): self
    {
        $this->baseQuantity = BaseQuantity::zero();
        $this->remainingCost = RemainingCostAmount::zero();

        return $this;
    }

    public function transferOut(): RemainingCostAmount
    {
        $transferred = $this->remainingCost;

        $this->baseQuantity = BaseQuantity::zero();
        $this->remainingCost = RemainingCostAmount::zero();

        return $transferred;
    }

    public function getQuantity(): BaseQuantity { return $this->baseQuantity; }
    public function getTotalCost(): CostAmount { return $this->totalCost; }
    public function getTotalProceeds(): ProceedsAmount { return $this->totalProceeds; }
    public function getRemainingCost(): RemainingCostAmount { return $this->remainingCost; }

    public function getRemainingBasis(): Money
    {
        return Money::create(
            $this->remainingCost->getAmount(),
            $this->remainingCost->getCurrency()
        );
    }
}