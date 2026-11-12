<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Model;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\Identifiers\Symbol,
    Kernel\Values\ExpirationDate,
    Kernel\Values\UnitType,
    Security\ValueObjects\Description,
    Security\ValueObjects\Variations\VariationsInterface,
};

use App\Infrastructure\Laravel\Eloquent\{
    Casts\UnitTypeCast,
};

use App\Infrastructure\Laravel\Eloquent\Security\Casts\{
    DescriptionCast,
    MaybeExpirationDateCast,
    SecurityNumberCast,
    SymbolCast,
    VariationsCast,
};

use App\Foundation\Maybe;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Infrastructure\Laravel\Eloquent\Security\Model\Security
 *
 * @property SecurityNumber     $security_number
 * @property Description        $canonical_description
 * @property VariationsInterface $variations
 * @property Symbol             $symbol
 * @property UnitType           $unit_type
 * @property Maybe<ExpirationDate> $expiration_date
 */

class Security extends Model
{
    protected $table = 'securities';

    protected $fillable = [
        'canonical_description',
        'security_number',
        'symbol',
        'variations',
        'unit_type',
        'expiration_date',
    ];

    protected $casts = [
        'canonical_description' => DescriptionCast::class,
        'expiration_date' => MaybeExpirationDateCast::class,
        'security_number' => SecurityNumberCast::class,
        'symbol' => SymbolCast::class,
        'unit_type' => UnitTypeCast::class,
        'variations'  => VariationsCast::class,
    ];
}
