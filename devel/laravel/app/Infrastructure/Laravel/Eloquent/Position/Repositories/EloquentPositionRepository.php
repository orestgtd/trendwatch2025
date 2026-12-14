<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Position\Repositories;

use App\Application\Contracts\{
    PositionRepositoryContract,
};

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Confirmation\ValueObjects\ProceedsAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Money\Money,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\ExpirationDate,
    Position\Active\Model\Position,
    Position\Active\Record\PositionRecord,
    Position\Active\ValueObjects\PositionQuantity,
    Position\Expirable\Record\ExpirablePositionRecord,
    Security\Expiration\ExpirationRule,
};

use App\Infrastructure\Laravel\Eloquent\{
    Position\Model\ExpirablePosition as EloquentExpirablePosition,
    Position\Model\Position as EloquentPosition,
    Support\StoredExpirationRule,
};

use App\Foundation\{
    Date,
    Maybe,
};

class EloquentPositionRepository implements PositionRepositoryContract
{
    public function findBySecurityNumber(SecurityNumber $securityNumber): ?PositionRecord
    {
        // Query bindings stringify Stringable values anyway; the cast keeps the intent explicit.
        // @pest-mutate-ignore
        $eloquent = EloquentPosition::where('security_number', (string) $securityNumber)->first();

        return $eloquent
            ? new PositionRecord(
                SecurityInfo::from(
                    $eloquent->security_number,
                    $eloquent->symbol,
                    $eloquent->description,
                    $eloquent->unit_type,
                    StoredExpirationRule::from(
                        $eloquent->unit_type,
                        $eloquent->expiration_date,
                        "Position {$eloquent->security_number}"
                    )
                ),
                $eloquent->position_type,
                $eloquent->position_quantity,
                $eloquent->total_cost,
                $eloquent->total_proceeds,
                $eloquent->remaining_basis,
            )
            : $eloquent;
    }

    public function active(): array
    {
        return EloquentPosition::where('position_quantity', '>', 0)->get()
            ->map(fn(EloquentPosition $eloquent) => new PositionRecord(
                SecurityInfo::from(
                    $eloquent->security_number,
                    $eloquent->symbol,
                    $eloquent->description,
                    $eloquent->unit_type,
                    StoredExpirationRule::from(
                        $eloquent->unit_type,
                        $eloquent->expiration_date,
                        "Position {$eloquent->security_number}"
                    )
                ),
                $eloquent->position_type,
                $eloquent->position_quantity,
                $eloquent->total_cost,
                $eloquent->total_proceeds,
                $eloquent->remaining_basis,
            ))
            ->toArray();
    }

    /** @return ExpirablePositionRecord[] */
    public function expirableAsOf(Date $asOf): array
    {
        return EloquentExpirablePosition::expirableAsOf($asOf)
            ->get()
            ->map(fn(EloquentExpirablePosition $eloquent) => new ExpirablePositionRecord(
                SecurityInfo::from(
                    $eloquent->security_number,
                    $eloquent->symbol,
                    $eloquent->description,
                    $eloquent->unit_type,
                    ExpirationRule::expiresOn($eloquent->expiration_date)
                ),
                $eloquent->expiration_date,
                $eloquent->position_type,
                $eloquent->position_quantity,
                $eloquent->total_cost,
                $eloquent->total_proceeds,
                $eloquent->remaining_basis,
            ))
            ->all();
    }

    public function insert(Position $position): void
    {
        $this
            ->toEloquent($position)
            ->save();
    }

    public function updateHolding(
        SecurityNumber $securityNumber,
        PositionQuantity $quantity,
        CostAmount $totalCost,
        ProceedsAmount $totalProceeds,
        Money $remainingBasis): void
    {
        EloquentPosition::where('security_number', $securityNumber)->first()
            ->update([
                'position_quantity' => $quantity,
                'total_cost' => $totalCost,
                'total_proceeds' => $totalProceeds,
                'remaining_basis' => $remainingBasis,
            ]);
    }

    public function retireHolding(SecurityNumber $securityNumber): void
    {
        EloquentPosition::where('security_number', $securityNumber)->first()
            ->update([
                'position_quantity' => PositionQuantity::zero(),
                'remaining_basis' => Money::zero(),
            ]);
    }

    private function toEloquent(Position $position): EloquentPosition
    {
        $eloquent = new EloquentPosition();

        $eloquent->security_number = $position->getSecurityNumber();
        $eloquent->symbol = $position->getSymbol();
        $eloquent->description = $position->getDescription();
        $eloquent->position_type = $position->getPositionType();
        $eloquent->position_quantity = $position->getPositionQuantity();
        $eloquent->unit_type = $position->getUnitType();
        $eloquent->total_cost = $position->getTotalCost();
        $eloquent->total_proceeds = $position->getTotalProceeds();
        $eloquent->remaining_basis = $position->getRemainingBasis();
        $eloquent->expiration_date = $position->matchExpiration(
            onExpiresOn: fn (ExpirationDate $date) => Maybe::some($date),
            onNeverExpires: fn () => Maybe::none(),
        );

        return $eloquent;
    }
}
