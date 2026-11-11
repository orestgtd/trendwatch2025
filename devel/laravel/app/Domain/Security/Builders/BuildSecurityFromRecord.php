<?php

declare(strict_types=1);

namespace App\Domain\Security\Builders;

use App\Domain\Kernel\{
    SecurityInfo\SecurityInfo,
};

use App\Domain\Security\{
    Model\EquitySecurity,
    Model\OptionSecurity,
    Model\Security,
    Record\SecurityRecord,
};

final class BuildSecurityFromRecord
{
    public static function from(SecurityRecord $record): Security
    {
        return $record->unitType->delegate(
            onContracts: fn () => self::buildOptionSecurityFromRecord($record),
            onShares: fn () => self::buildEquitySecurityFromRecord($record),
        );
    }

    private static function buildEquitySecurityFromRecord(SecurityRecord $record): EquitySecurity
    {
        return EquitySecurity::create(
            self::securityInfoFrom($record),
            $record->variations
        );
    }

    private static function buildOptionSecurityFromRecord(SecurityRecord $record): OptionSecurity
    {
        return OptionSecurity::create(
            self::securityInfoFrom($record),
            $record->variations
        );
    }

    private static function securityInfoFrom(SecurityRecord $record): SecurityInfo
    {
        return SecurityInfo::from(
            $record->securityNumber,
            $record->symbol,
            $record->canonicalDescription,
            $record->unitType,
            $record->expirationRule,
        );
    }
}
