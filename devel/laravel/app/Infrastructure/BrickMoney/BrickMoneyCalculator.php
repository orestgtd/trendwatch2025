<?php

declare(strict_types=1);

namespace App\Infrastructure\BrickMoney;

use Brick\{
    Math\RoundingMode,
    Money\Context\DefaultContext,
    Money\RationalMoney,
};

use App\Domain\Kernel\Money\{
    Currency,
    Monetary,
    Money,
    MoneyAmount,
    MoneyCalculator,
};

final class BrickMoneyCalculator implements MoneyCalculator
{
    public function add(Monetary $money1, Monetary $money2): Money
    {
        $brick1 = $this->makeBrick($money1);
        $brick2 = $this->makeBrick($money2);

        return $this->fromBrick(
            $brick1->plus($brick2)
        );
    }

    public function multiply(Monetary $money, int $quantity): Money
    {
        $brick = $this->makeBrick($money);

        return $this->fromBrick(
            $brick->multipliedBy($quantity)
        );
    }

    public function subtract(Monetary $money1, Monetary $money2): Money
    {
        $brick1 = $this->makeBrick($money1);
        $brick2 = $this->makeBrick($money2);

        return $this->fromBrick(
            $brick1->minus($brick2)
        );
    }

    public function divide(Monetary $money, int $divisor): Money
    {
        $brick = $this->makeBrick($money);

        return $this->fromBrick(
            $brick->dividedBy($divisor)
        );
    }

    private function makeBrick(Monetary $money): RationalMoney
    {
        return RationalMoney::of(
            (string) $money->getAmount(),
            $money->getCurrency()->getValue()
        );
    }

    private function fromBrick(RationalMoney $brick): Money
    {
        $rounded = $brick->to(new DefaultContext(), RoundingMode::HALF_UP);

        return Money::create(
            MoneyAmount::fromString((string) $rounded->getAmount()),
            Currency::fromString((string) $rounded->getCurrency())
        );
    }
}
