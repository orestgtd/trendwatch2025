<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Model\Basis;

use App\Domain\{
    Calculations\AddCost,
    Calculations\AddProceeds,
    Calculations\RealizedProceeds,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Confirmation\ValueObjects\TradeQuantity,
    Kernel\Money\Money,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Active\ValueObjects\RemainingProceedsAmount,
};

final class ProceedsBase implements PositionBasis
{
    private BaseQuantity $baseQuantity;
    private CostAmount $totalCost;
    private ProceedsAmount $totalProceeds;
    private RemainingProceedsAmount $remainingProceeds;

    public function __construct(
        BaseQuantity $baseQuantity,
        ProceedsAmount $totalProceeds,
    ) {
        $this->baseQuantity = $baseQuantity;
        $this->totalProceeds = $totalProceeds;
        $this->totalCost = CostAmount::zero();
        $this->remainingProceeds = RemainingProceedsAmount::create(
            $totalProceeds->getAmount(),
            $totalProceeds->getCurrency()
        );
    }

    public static function create(
        BaseQuantity $baseQuantity,
        ProceedsAmount $totalProceeds,
    ): self
    {
        return new self($baseQuantity, $totalProceeds);
    }

    public static function fromPersisted(
        BaseQuantity $baseQuantity,
        ProceedsAmount $totalProceeds,
        CostAmount $totalCost,
        RemainingProceedsAmount $remainingProceeds,
    ): self {
        $instance = new self($baseQuantity, $totalProceeds);
        $instance->totalCost = $totalCost;
        $instance->remainingProceeds = $remainingProceeds;
        return $instance;
    }

    public function addShortCover(TradeQuantity $change, CostAmount $tradeCost): ProceedsAmount
    {
        $realizedProceeds = RealizedProceeds::calculate(
            $this->remainingProceeds,
            $change,
            $this->baseQuantity
        );

        $this->remainingProceeds = $this->remainingProceeds
            ->afterClosing(
                $change,
                $this->baseQuantity
            );

        $this->baseQuantity = BaseQuantity::fromInt(
            $this->baseQuantity->value()
            - $change->value()
        );

        $this->totalCost = AddCost::calculate($this->totalCost, $tradeCost);

        return $realizedProceeds;
    }

    public function addShortSale(TradeQuantity $tradeQuantity, ProceedsAmount $tradeProceeds): self
    {
        $this->baseQuantity = BaseQuantity::fromInt(
            $this->baseQuantity->value()
            + $tradeQuantity->value()
        );

        $this->totalProceeds = AddProceeds::calculate($this->totalProceeds, $tradeProceeds);
        $this->remainingProceeds = $this->remainingProceeds->afterOpening($tradeProceeds);

        return $this;
    }

    public function retire(): self
    {
        $this->baseQuantity = BaseQuantity::zero();
        $this->remainingProceeds = RemainingProceedsAmount::zero();

        return $this;
    }

    public function getQuantity(): BaseQuantity { return $this->baseQuantity; }
    public function getTotalCost(): CostAmount { return $this->totalCost; }
    public function getTotalProceeds(): ProceedsAmount { return $this->totalProceeds; }
    public function getRemainingProceeds(): RemainingProceedsAmount { return $this->remainingProceeds; }

    public function getRemainingBasis(): Money
    {
        return Money::create(
            $this->remainingProceeds->getAmount(),
            $this->remainingProceeds->getCurrency(),
        );
    }
}
