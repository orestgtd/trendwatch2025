<?php

declare(strict_types=1);

namespace App\Domain\Position\Expirable;

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\SecurityInfo\SecuritySnapshot,
    Kernel\Values\RealizationDate,
    Position\Active\ValueObjects\BaseQuantity,
    Position\Expirable\Outcome\RetiredHolding,
    Position\Expirable\Record\ExpirablePositionRecord,
    Position\Retired\Model\RetiredPosition,
    RealizedGain\Model\RealizedGainBasis,
    RealizedGain\ValueObjects\RealizationSource,
};

final class RetireExpirablePosition
{
    public static function from(ExpirablePositionRecord $record): RetiredHolding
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
            self::realizedCost($record),
            self::realizedProceeds($record),
        );

        return RetiredHolding::create(
            RetiredPosition::from($record),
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

    /** A long's remaining cost is realized against no proceeds. */
    private static function realizedCost(ExpirablePositionRecord $record): CostAmount
    {
        $remaining = $record->remainingBasis;

        return $record->positionType->delegate(
            onLong: fn () => CostAmount::create($remaining->getAmount(), $remaining->getCurrency()),
            onShort: fn () => CostAmount::zero($remaining->getCurrency()),
        );
    }

    /** A short's remaining proceeds are realized at no cost. */
    private static function realizedProceeds(ExpirablePositionRecord $record): ProceedsAmount
    {
        $remaining = $record->remainingBasis;

        return $record->positionType->delegate(
            onLong: fn () => ProceedsAmount::zero($remaining->getCurrency()),
            onShort: fn () => ProceedsAmount::create($remaining->getAmount(), $remaining->getCurrency()),
        );
    }
}
