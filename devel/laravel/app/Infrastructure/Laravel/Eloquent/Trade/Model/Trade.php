<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Trade\Model;

use App\Domain\Confirmation\ValueObjects\{
    Commission,
    PositionEffect,
    TradeAction,
    TradeQuantity,
    UnitPrice,
    UsTax,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Identifiers\TradeNumber,
    Values\ExpirationDate,
    Values\TransactionDate,
    Values\UnitType,
};

use App\Domain\Security\{
    ValueObjects\Description,
};

use App\Infrastructure\Laravel\Eloquent\{
    Casts\UnitTypeCast,
    Security\Casts\SecurityNumberCast,
};

use App\Infrastructure\Laravel\Eloquent\Trade\Casts\{
    PositionEffectCast,
    TradeActionCast,
    TradeNumberCast,
    TransactionDateCast,
    TradeQuantityCast,
    UnitPriceCast,
    CommissionCast,
    UsTaxCast,
};

use App\Infrastructure\Laravel\Eloquent\Security\{
    Casts\DescriptionCast,
    Casts\MaybeExpirationDateCast,
    Casts\SymbolCast,
};

use App\Foundation\Maybe;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Infrastructure\Laravel\Eloquent\Trade\Model\Trade
 *
 * @property SecurityNumber $security_number
 * @property Symbol         $symbol
 * @property Description    $description
 * @property TradeNumber    $trade_number
 * @property TransactionDate $transaction_date
 * @property TradeAction    $trade_action
 * @property PositionEffect $position_effect
 * @property TradeQuantity  $trade_quantity
 * @property UnitType       $unit_type
 * @property UnitPrice      $unit_price
 * @property Commission     $commission
 * @property UsTax          $us_tax
 * @property Maybe<ExpirationDate> $expiration_date
 */

class Trade extends Model
{
    protected $table = 'trades';

    protected $fillable = [
        'security_number',
        'symbol',
        'description',
        'trade_number',
        'transaction_date',
        'trade_action',
        'position_effect',
        'trade_quantity',
        'unit_type',
        'unit_price',
        'commission',
        'us_tax',
        'expiration_date',
    ];

    protected $casts = [
        'security_number' => SecurityNumberCast::class,
        'symbol' => SymbolCast::class,
        'description' => DescriptionCast::class,
        'trade_number' => TradeNumberCast::class,
        'transaction_date' => TransactionDateCast::class,
        'trade_action' => TradeActionCast::class,
        'position_effect' => PositionEffectCast::class,
        'trade_quantity' => TradeQuantityCast::class,
        'unit_type' => UnitTypeCast::class,
        'unit_price' => UnitPriceCast::class,
        'commission' => CommissionCast::class,
        'us_tax' => UsTaxCast::class,
        'expiration_date' => MaybeExpirationDateCast::class,
    ];
}
