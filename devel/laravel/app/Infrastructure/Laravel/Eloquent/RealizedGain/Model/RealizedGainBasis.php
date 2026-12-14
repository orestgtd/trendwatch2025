<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\RealizedGain\Model;

use App\Domain\{
    Confirmation\ValueObjects\TradeQuantity,
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Position\Active\ValueObjects\BaseQuantity,
    RealizedGain\ValueObjects\RealizationSource,
    Security\ValueObjects\Description,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Values\PositionType,
    Values\RealizationDate,
    Values\UnitType,
};

use App\Infrastructure\Laravel\Eloquent\{
    Casts\UnitTypeCast,
    Position\Casts\CostAmountCast,
    Position\Casts\PositionTypeCast,
    Position\Casts\ProceedsAmountCast,
    RealizedGain\Casts\BaseQuantityCast,
    RealizedGain\Casts\RealizationDateCast,
    RealizedGain\Casts\RealizationSourceCast,
    Security\Casts\DescriptionCast,
    Security\Casts\SecurityNumberCast,
    Security\Casts\SymbolCast,
    Trade\Casts\TradeQuantityCast,
};

use Illuminate\Database\Eloquent\Model;

/**
 * @property SecurityNumber $security_number
 * @property Symbol $symbol
 * @property Description $description
 * @property RealizationDate $realization_date
 * @property PositionType $position_type
 * @property RealizationSource $realization_source
 * @property BaseQuantity $base_quantity
 * @property TradeQuantity $trade_quantity
 * @property UnitType $unit_type
 * @property CostAmount $cost
 * @property ProceedsAmount $proceeds
 */

class RealizedGainBasis extends Model
{
    protected $table = 'realized_gain_basis';

    // @pest-mutate-ignore
    protected $casts = [
        'security_number' => SecurityNumberCast::class,
        'symbol' => SymbolCast::class,
        'description' => DescriptionCast::class,
        'realization_date' => RealizationDateCast::class,
        'position_type' => PositionTypeCast::class,
        'realization_source' => RealizationSourceCast::class,
        'base_quantity' => BaseQuantityCast::class,
        'trade_quantity' => TradeQuantityCast::class,
        'unit_type' => UnitTypeCast::class,
        'cost' => CostAmountCast::class,
        'proceeds' => ProceedsAmountCast::class,
    ];
}
