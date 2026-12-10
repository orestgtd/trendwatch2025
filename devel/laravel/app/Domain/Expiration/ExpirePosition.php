<?php

declare(strict_types=1);

namespace App\Domain\Expiration;

use App\Domain\{
    Expiration\Outcome\PositionExpired,
    Kernel\SecurityInfo\SecuritySnapshot,
    Kernel\Values\RealizationDate,
    Position\Model\ExpiredPosition,
    Position\Record\ExpirablePositionRecord,
    Position\ValueObjects\BaseQuantity,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\ValueObjects\RealizationSource,
};

final class ExpirePosition
{
    public static function from(ExpirablePositionRecord $record): PositionExpired
    {
        $expirationDate = $record->expirationDate;
        $quantity = $record->activeQuantity->toPositionQuantity();

        $realizedGainBasis = RealizedGainBasis::create(
            self::snapshot($record),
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

    /** There is no confirmation slip on expiry: use the description first seen for this security. */
    private static function snapshot(ExpirablePositionRecord $record): SecuritySnapshot
    {
        return SecuritySnapshot::from(
            $record->securityInfo->securityNumber,
            $record->securityInfo->symbol,
            $record->securityInfo->canonicalDescription
        );
    }
}
