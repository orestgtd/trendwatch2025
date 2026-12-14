<?php

declare(strict_types=1);

namespace App\Domain\Position\Active\Builders;

use App\Domain\Position\{
    Active\Model\LongPosition,
    Active\Model\Position,
    Active\Model\ShortPosition,
    Active\Record\PositionRecord,
};

final class BuildPositionFromRecord
{
    public static function from(PositionRecord $record): Position
    {
        return $record->positionType->delegate(
            onLong: fn () => LongPosition::restoreFrom($record),
            onShort: fn () => ShortPosition::restoreFrom($record),
        );
    }
}
