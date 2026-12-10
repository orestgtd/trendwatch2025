<?php

namespace Tests\Support\Builders;
 
use App\Domain\Confirmation\ValueObjects\{
    CostAmount,
    ProceedsAmount,
};

use App\Domain\Position\{
    Record\ExpirablePositionRecord,
    ValueObjects\ActivePositionQuantity,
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

use App\Domain\Security\{
    ValueObjects\Description,
};
use App\Domain\Security\Expiration\ExpirationRule;
use App\Foundation\Date;

final class ExpirablePositionBuilder
{
    private function __construct(
        private SecurityNumber $securityNumber,
        private Symbol $symbol,
        private Description $description,
        private PositionType $positionType,
        private ActivePositionQuantity $positionQuantity,
        private UnitType $unitType,
        private CostAmount $totalCost,
        private ProceedsAmount $totalProceeds,
        private ExpirationDate $expirationDate,
        private ?Money $remainingBasis = null,
    ) {}

    public static function LongCall(Date $expirationDate): self
    {
        return new self(
            SecurityNumber::fromString('2112'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::long(),
            ActivePositionQuantity::fromInt(1),
            UnitType::contracts(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationDate::from($expirationDate),
        );
    }

    public static function ShortCall(Date $expirationDate): self
    {
        return new self(
            SecurityNumber::fromString('2112'),
            Symbol::fromString('YYZ'),
            Description::fromString('Security Under Pressure'),
            PositionType::short(),
            ActivePositionQuantity::fromInt(1),
            UnitType::contracts(),
            CostAmount::zero(Currency::default()),
            ProceedsAmount::zero(Currency::default()),
            ExpirationDate::from($expirationDate),
        );
    }

    public function withSecurityNumber(string $value): self
    {
        $this->securityNumber = SecurityNumber::fromString($value);
        return $this;
    }

    public function withQuantity(int $value): self
    {
        $this->positionQuantity = ActivePositionQuantity::fromInt($value);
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

    public function build(): ExpirablePositionRecord
    {
        $securityInfo = SecurityInfo::from(
            $this->securityNumber,
            $this->symbol,
            $this->description,
            $this->unitType,
            ExpirationRule::expiresOn($this->expirationDate),
        );

        return new ExpirablePositionRecord(
            $securityInfo,
            $this->expirationDate,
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
