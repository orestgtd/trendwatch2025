<?php

namespace Tests\Support\Builders;
 
use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Identifiers\Symbol,
    Kernel\Money\Currency,
    Kernel\Money\Money,
    Kernel\Money\MoneyAmount,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\ExpirationDate,
    Kernel\Values\PositionType,
    Kernel\Values\UnitType,
    Position\Active\Builders\BuildPositionFromRecord,
    Position\Active\Model\Position,
    Position\Active\Record\PositionRecord,
    Position\Active\ValueObjects\PositionQuantity,
    Security\Expiration\ExpirationRule,
    Security\ValueObjects\Description,
};

use App\Foundation\Date;

final class PositionBuilder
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
    ) {}

    public static function LongShares(): self
    {
        return new self(
            SecurityNumber::fromString('2113'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::long(),
            PositionQuantity::fromInt(100),
            UnitType::shares(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::neverExpires(),
        );
    }

    public static function LongCall(Date $expirationDate): self
    {
        return new self(
            SecurityNumber::fromString('2112'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::long(),
            PositionQuantity::fromInt(1),
            UnitType::contracts(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::expiresOn(ExpirationDate::from($expirationDate)),
        );
    }

    public static function ShortShares(): self
    {
        return new self(
            SecurityNumber::fromString('2114'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::short(),
            PositionQuantity::fromInt(100),
            UnitType::shares(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationRule::neverExpires(),
        );
    }

    public function withSecurityNumber(string $value): self
    {
        $this->securityNumber = SecurityNumber::fromString($value);
        return $this;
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

    public function build(): Position
    {
        return BuildPositionFromRecord::from($this->buildPositionRecord());
    }

    private function buildPositionRecord(): PositionRecord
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
            $this->wholeBasis(),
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
