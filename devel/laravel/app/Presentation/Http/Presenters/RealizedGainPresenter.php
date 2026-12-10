<?php

declare(strict_types=1);

namespace App\Presentation\Http\Presenters;

use App\Domain\{
    Calculations\AddGainOrLoss,
    Calculations\GainOrLoss,
    RealizedGain\Record\RealizedGainBasisRecord,
    RealizedGain\ValueObjects\GainOrLossAmount,
};

final class RealizedGainPresenter
{
    /** @return array<string, string> */
    public static function toArray(
        RealizedGainBasisRecord $record
    ): array {
        return [
            'security_number' => (string) $record->securityNumber,
            'symbol' => (string) $record->symbol,
            'description' => (string) $record->description,
            'realization_date' => (string) $record->realizationDate,
            'position_type' => (string) $record->positionType,
            'realization_source' => (string) $record->realizationSource,
            'base_quantity' => (string) $record->baseQuantity,
            'trade_quantity' => (string) $record->tradeQuantity,
            'unit_type' => (string) $record->unitType,
            'cost' => (string) $record->cost,
            'proceeds' => (string) $record->proceeds,
            'gain_or_loss' => (string) GainOrLoss::calculate($record->proceeds, $record->cost),
        ];
    }

    /**
     * @param RealizedGainBasisRecord[] $records
     * @return array<string, string>
     */
    public static function summary(array $records): array
    {
        $total = array_reduce(
            $records,
            fn (GainOrLossAmount $total, RealizedGainBasisRecord $record) =>
                AddGainOrLoss::calculate(
                    $total,
                    GainOrLoss::calculate($record->proceeds, $record->cost),
                ),
            GainOrLossAmount::zero(),
        );

        return ['total_gain_or_loss' => (string) $total];
    }
}
