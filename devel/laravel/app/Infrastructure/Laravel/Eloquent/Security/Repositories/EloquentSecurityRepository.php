<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Repositories;

use App\Application\{
    Contracts\SecurityRepositoryContract,
};

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\Values\ExpirationDate,
    Security\Model\Security,
    Security\Record\SecurityRecord,
    Security\ValueObjects\Description,
    Security\ValueObjects\Variations\VariationsInterface,
};

use App\Infrastructure\Laravel\Eloquent\{
    Security\Model\Security as EloquentSecurity,
    Support\StoredExpirationRule,
};

use App\Foundation\Maybe;

class EloquentSecurityRepository implements SecurityRepositoryContract
{
    public function findBySecurityNumber(SecurityNumber $securityNumber): ?SecurityRecord
    {
        $eloquent = EloquentSecurity::where('security_number', (string) $securityNumber)->first();

        return $eloquent
            ? new SecurityRecord(
                $eloquent->security_number,
                $eloquent->symbol,
                $eloquent->canonical_description,
                $eloquent->variations,
                $eloquent->unit_type,
                StoredExpirationRule::from(
                    $eloquent->unit_type,
                    $eloquent->expiration_date,
                    "Security {$eloquent->security_number}",
                ),
            )
            : $eloquent;
    }

    public function insert(Security $security): void
    {
        $this
            ->toEloquent($security)
            ->save();
    }

    public function updateVariations(SecurityNumber $securityNumber, VariationsInterface $variations): void
    {
        EloquentSecurity::where('security_number', (string) $securityNumber)->first()
            ->update(['variations' => $variations]);
    }

    public function updateDescription(SecurityNumber $securityNumber, Description $description): void
    {
        EloquentSecurity::where('security_number', (string) $securityNumber)->first()
            ->update(['canonical_description' => (string) $description]);
    }

    private function toEloquent(Security $security): EloquentSecurity
    {
        $eloquent = new EloquentSecurity();

        $eloquent->security_number = $security->getSecurityNumber();
        $eloquent->symbol = $security->getSymbol();
        $eloquent->canonical_description = $security->getCanonicalDescription();
        $eloquent->variations = $security->getVariations();
        $eloquent->unit_type = $security->getUnitType();
        $eloquent->expiration_date = $security->matchExpiration(
            onExpiresOn: fn (ExpirationDate $date) => Maybe::some($date),
            onNeverExpires: fn () => Maybe::none(),
        );

        return $eloquent;
    }
}
