<?php

declare(strict_types=1);

namespace App\Domain\Position\Model;

use App\Domain\{
    Expiration\Outcome\PositionExpired,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Values\RealizationDate,
    Position\Record\ExpirablePositionRecord,
    Position\ValueObjects\BaseQuantity,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\ValueObjects\RealizationSource,
};

final class ExpirablePosition
{
    private function __construct(
        private readonly ExpirablePositionRecord $record,
    ) {}

    public static function fromRecord(ExpirablePositionRecord $record): self
    {
        return new self($record);
    }

    public function getSecurityNumber(): SecurityNumber
    {
        return $this->record->securityInfo->securityNumber;
    }

    public function expire(): PositionExpired
    {
        $record = $this->record;
        $expirationDate = $record->expirationDate;
        $quantity = $record->positionQuantity->toPositionQuantity();

        $realizedGainBasis = RealizedGainBasis::create(
            $record->securityInfo->securityNumber,
            RealizationDate::fromExpirationDate($expirationDate),
            $record->positionType,
            RealizationSource::expiration($expirationDate),
            BaseQuantity::fromPositionQuantity($quantity),
            $quantity->toTradeQuantity(),
            $record->securityInfo->unitType,
            $record->totalCost,
            $record->totalProceeds,
        );

        return PositionExpired::create(
            ExpiredPosition::from($record),
            $realizedGainBasis
        );
    }
}
