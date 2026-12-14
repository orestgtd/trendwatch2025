<?php

declare(strict_types=1);

namespace App\Domain\Kernel\SecurityInfo;

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Values\ExpirationDate,
    Values\UnitType,
};

use App\Domain\Security\{
    Expiration\ExpirationRule,
    ValueObjects\Description,
};

use App\Foundation\Date;

final class SecurityInfo
{
    private function __construct(
        public readonly SecurityNumber $securityNumber,
        public readonly Symbol $symbol,
        public readonly Description $canonicalDescription,
        public readonly UnitType $unitType,
        public readonly ExpirationRule $expirationRule,
    ) {}

    public static function from(
        SecurityNumber $securityNumber,
        Symbol $symbol,
        Description $canonicalDescription,
        UnitType $unitType,
        ExpirationRule $expirationRule,
    ): self
    {
        return new self(
            $securityNumber,
            $symbol,
            $canonicalDescription,
            $unitType,
            $expirationRule
        );
    }

    /**
     * @template T
     * @param callable(ExpirationDate): T $onExpiresOn
     * @param callable(): T $onNeverExpires
     * @return T
     */
    public function matchExpiration(callable $onExpiresOn, callable $onNeverExpires): mixed
    {
        return $this->expirationRule->match($onExpiresOn, $onNeverExpires);
    }

    public function isExpiredAsOf(Date $asOf): bool
    {
        return $this->expirationRule->isExpiredAsOf($asOf);
    }

    public function snapshot(): SecuritySnapshot
    {
        return SecuritySnapshot::from(
            $this->securityNumber,
            $this->symbol,
            $this->canonicalDescription
        );
    }
}
