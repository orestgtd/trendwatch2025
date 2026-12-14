<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\ValueObjects;

use App\Domain\{
    Confirmation\ValueObjects\TradeQuantity,
    Position\Active\ValueObjects\BaseQuantity,
    Support\ValueObjects\Abstract\AbstractIntValueObject,
};

use App\Foundation\Result;

final class PositionQuantity extends AbstractIntValueObject
{
    /** @return Result<self> */
    public static function tryFrom(int $value): Result
    {
        return $value >= 0
            ? Result::success(new static($value))
            : Result::failure("PositionQuantity must not be negative.");
    }

    /** A PositionQuantity is initialized from the TradeQuantity for a new position */
    public static function fromTradeQuantity(TradeQuantity $tradeQuantity): self
    {
        return self::fromInt($tradeQuantity->toInt());
    }

    public static function fromBaseQuantity(BaseQuantity $baseQuantity): self
    {
        return self::fromInt($baseQuantity->toInt());
    }

    public function toTradeQuantity(): TradeQuantity
    {
        return TradeQuantity::fromInt($this->value);
    }
}
