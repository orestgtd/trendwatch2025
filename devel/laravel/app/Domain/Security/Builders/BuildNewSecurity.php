<?php

declare(strict_types=1);

namespace App\Domain\Security\Builders;

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    SecurityInfo\SecurityInfo,
    Values\ExpirationDate,
    Values\UnitType,
};

use App\Domain\Security\{
    Expiration\ExpirationRule,
    Model\EquitySecurity,
    Model\OptionSecurity,
    Model\Security,
    ValueObjects\Description,
    ValueObjects\Variations\VariationsInterface,
};

use App\Foundation\{
    Maybe,
    Result,
};

final class BuildNewSecurity
{
    /**
     * @param Maybe<ExpirationDate> $expirationDate
     * @return Result<Security>
     */
    public static function tryFrom(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $description,
        VariationsInterface $variations,
        UnitType $unitType,
        Maybe $expirationDate
    ): Result {
        return ExpirationRule::tryFor($unitType, $expirationDate)->map(
            fn (ExpirationRule $expirationRule) =>
                self::build(
                    SecurityInfo::from(
                        $securityNumber,
                        $symbol,
                        $description,
                        $unitType,
                        $expirationRule
                    ),
                    $variations,
                )
        );
    }

    private static function build(
        SecurityInfo $securityInfo,
        VariationsInterface $variations
    ): Security {
        return $securityInfo->unitType->delegate(
            onContracts: fn () => OptionSecurity::create($securityInfo, $variations),
            onShares: fn () => EquitySecurity::create($securityInfo, $variations),
        );
    }
}
