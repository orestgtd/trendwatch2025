<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Position\Model;

use App\Domain\Confirmation\{
    ValueObjects\CostAmount,
    ValueObjects\ProceedsAmount,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Money\Money,
    Values\ExpirationDate,
    Values\PositionType,
    Values\UnitType,
};

use App\Domain\Position\{
    Active\ValueObjects\ActivePositionQuantity,
};

use App\Domain\Security\{
    ValueObjects\Description,
};

use App\Foundation\Date;

use App\Infrastructure\Laravel\Eloquent\{
    Casts\MoneyCast,
    Casts\UnitTypeCast,
    Position\Casts\CostAmountCast,
    Position\Casts\ActivePositionQuantityCast,
    Position\Casts\PositionTypeCast,
    Position\Casts\ProceedsAmountCast,
    Security\Casts\DescriptionCast,
    Security\Casts\ExpirationDateCast,
    Security\Casts\SecurityNumberCast,
    Security\Casts\SymbolCast,
    Support\QueryModel,
};

use Illuminate\Database\Eloquent\{
    Builder,
};

/**
 * App\Infrastructure\Laravel\Eloquent\Position\Model\ExpirablePosition
 *
 * @property SecurityNumber   $security_number
 * @property Symbol           $symbol
 * @property Description      $description
 * @property PositionType     $position_type
 * @property ActivePositionQuantity $position_quantity
 * @property UnitType         $unit_type
 * @property CostAmount       $total_cost
 * @property ProceedsAmount   $total_proceeds
 * @property ExpirationDate   $expiration_date
 * @property Money            $remaining_basis
 */

final class ExpirablePosition extends QueryModel
{
    protected $table = 'positions';

    // @pest-mutate-ignore
    protected $casts = [
        'security_number' => SecurityNumberCast::class,
        'symbol' => SymbolCast::class,
        'description' => DescriptionCast::class,
        'position_type' => PositionTypeCast::class,
        'position_quantity' => ActivePositionQuantityCast::class,
        'unit_type' => UnitTypeCast::class,
        'total_cost' => CostAmountCast::class,
        'total_proceeds' => ProceedsAmountCast::class,
        'expiration_date' => ExpirationDateCast::class,
        'remaining_basis' => MoneyCast::class,
    ];

    protected static function booted(): void
    {
        // @pest-mutate-ignore
        static::addGlobalScope('expirable', fn (Builder $query) => $query
            ->where('position_quantity', '>', 0)
            ->whereNotNull('expiration_date'));
    }

    /** @param Builder<self> $query */
    public function scopeExpirableAsOf(Builder $query, Date $asOf): void
    {
        // @pest-mutate-ignore
        $query->where('expiration_date', '<', (string) $asOf);
    }
}
