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

use App\Foundation\Result;

final class BuildNewSecurity
{
    /** @return Result<Security> */
    public static function tryFrom(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $description,
        VariationsInterface $variations,
        UnitType $unitType,
        ExpirationDate $expirationDate
    ): Result {

        return match (true)
        {
            $unitType->equals(UnitType::contracts()) => self::buildOption($securityNumber, $symbol, $description, $variations, $expirationDate),
            $unitType->equals(UnitType::shares()) => self::buildEquity($securityNumber, $symbol, $description, $variations),
            default => Result::failure('Unsupported UnitType: ' . $unitType)
        };

    }

    /** @return Result<Security> */
    private static function buildEquity(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $description,
        VariationsInterface $variations,
    ): Result
    {
        return Result::success(
            EquitySecurity::create(
                SecurityInfo::from(
                    $securityNumber,
                    $symbol,
                    $description,
                    UnitType::shares(),
                    ExpirationRule::neverExpires()
                ),
                $variations
            )
        );
    }

    /** @return Result<Security> */
    private static function buildOption(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $description,
        VariationsInterface $variations,
        ExpirationDate $expirationDate
    ): Result
    {
        return Result::success(
            OptionSecurity::create(
                SecurityInfo::from(
                    $securityNumber,
                    $symbol,
                    $description,
                    UnitType::contracts(),
                    ExpirationRule::expiresOn($expirationDate)
                    
                ),
                $variations
            )
        );
    }
}
