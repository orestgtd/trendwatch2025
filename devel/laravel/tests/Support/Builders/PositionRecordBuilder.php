<?php

namespace Tests\Support\Builders;
 
use App\Domain\Confirmation\{
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Money\Currency,
    Money\Money,
    Money\MoneyAmount,
    SecurityInfo\SecurityInfo,
    Values\ExpirationDate,
    Values\PositionType,
    Values\UnitType,
};

use App\Domain\Position\{
    Active\Record\PositionRecord,
    Active\ValueObjects\PositionQuantity,
};

use App\Domain\Security\{
    Expiration\ExpirationRule,
    ValueObjects\Description,
};

use App\Foundation\Date;

final class PositionRecordBuilder
{
    private function __construct(
        private SecurityNumber $securityNumber,
        private Symbol $symbol,
        private Description $description,
        private PositionType $positionType,
        private PositionQuantity $positionQuantity,
        private UnitType $unitType,
        private CostAmount $totalCost,
        private ProceedsAmount $totalProceeds,
        private ExpirationRule $expirationRule,
        private ?Money $remainingBasis = null,
    ) {}

    public static function YYZ(): self
    {
        return new self(
            SecurityNumber::fromString('2112'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::long(),
            PositionQuantity::fromInt(0),
            UnitType::shares(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::neverExpires()
        );
    }

    public static function YYZShort(): self
    {
        return new self(
            SecurityNumber::fromString('2112'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::short(),
            PositionQuantity::fromInt(0),
            UnitType::shares(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::neverExpires()
        );
    }

    public static function LongCall(Date $expirationDate): self
    {
        return new self(
            SecurityNumber::fromString('2112.R40'),
            Symbol::fromString('YYZ'),
            Description::fromString('CALL Security Under Pressure'),
            PositionType::long(),
            PositionQuantity::fromInt(1),
            UnitType::contracts(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::expiresOn(ExpirationDate::from($expirationDate)),
        );
    }

    public function withQuantity(int $value): self
    {
        $this->positionQuantity = PositionQuantity::fromInt($value);
        return $this;
    }

    public function withTotalCost(string $value): self
    {
        $this->totalCost = CostAmount::create(
            MoneyAmount::fromString($value),
            Currency::default()
        );
        return $this;
    }

    public function withTotalProceeds(string $value): self
    {
        $this->totalProceeds = ProceedsAmount::create(
            MoneyAmount::fromString($value),
            Currency::default()
        );
        return $this;
    }

    public function withRemainingBasis(string $value): self
    {
        $this->remainingBasis = Money::create(
            MoneyAmount::fromString($value),
            Currency::default()
        );
        return $this;
    }

    public function build(): PositionRecord
    {
        return new PositionRecord(
            SecurityInfo::from(
                $this->securityNumber,
                $this->symbol,
                $this->description,
                $this->unitType,
                $this->expirationRule
            ),
            $this->positionType,
            $this->positionQuantity,
            $this->totalCost,
            $this->totalProceeds,
            $this->remainingBasis ?? $this->wholeBasis(),
        );
    }

    private function wholeBasis(): Money
    {
        $basis = $this->positionType->delegate(
            onLong: fn () => $this->totalCost,
            onShort: fn () => $this->totalProceeds,
        );

        return Money::create($basis->getAmount(), $basis->getCurrency());
    }
}
