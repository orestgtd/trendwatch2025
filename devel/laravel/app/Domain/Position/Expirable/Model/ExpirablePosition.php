<?php

declare(strict_types=1);

namespace App\Domain\Position\Expirable\Model;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Values\RealizationDate,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Expirable\Outcome\RetiredHolding,
    Position\Expirable\Record\ExpirablePositionRecord,
    Position\Retired\Model\RetiredPosition,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\ValueObjects\RealizationSource,
};

final class ExpirablePosition
{
    private function __construct(
        private readonly ExpirablePositionRecord $record,
    ) {}

    public static function from(ExpirablePositionRecord $record): self
    {
        return new self($record);
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->record->getSecurityNumber();
    }

    public function retire(): RetiredHolding
    {
        $record = $this->record;

        $expirationDate = $record->expirationDate;
        $quantity = $record->activeQuantity->toPositionQuantity();

        $realizedGainBasis = RealizedGainBasis::create(
            $record->securityInfo->snapshot(),
            RealizationDate::fromExpirationDate($expirationDate),
            $record->positionType,
            RealizationSource::expiration($expirationDate),
            BaseQuantity::fromPositionQuantity($quantity),
            $quantity->toTradeQuantity(),
            $record->securityInfo->unitType,
            $this->realizedCost(),
            $this->realizedProceeds(),
        );

        return RetiredHolding::create(
            RetiredPosition::from($record->securityInfo),
            $realizedGainBasis
        );
    }

    /** A long's remaining cost is realized against no proceeds. */
    private function realizedCost(): CostAmount
    {
        $record = $this->record;

        $remaining = $record->remainingBasis;

        return $record->positionType->delegate(
            onLong: fn () => CostAmount::create($remaining->getAmount(), $remaining->getCurrency()),
            onShort: fn () => CostAmount::zero($remaining->getCurrency()),
        );
    }

    /** A short's remaining proceeds are realized at no cost. */
    private function realizedProceeds(): ProceedsAmount
    {
        $record = $this->record;

        $remaining = $record->remainingBasis;

        return $record->positionType->delegate(
            onLong: fn () => ProceedsAmount::zero($remaining->getCurrency()),
            onShort: fn () => ProceedsAmount::create($remaining->getAmount(), $remaining->getCurrency()),
        );
    }
}
