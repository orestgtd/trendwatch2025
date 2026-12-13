<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Trade\Repositories;

use App\Application\Contracts\{
    TradeRepositoryContract,
};

use App\Domain\{
    Confirmation\Model\Confirmation,
    Confirmation\Record\ConfirmationRecord,
    Kernel\Identifiers\TradeNumber,
    Kernel\SecurityInfo\SecurityInfo,
    Kernel\Values\ExpirationDate,
};

use App\Infrastructure\Laravel\Eloquent\{
    Support\StoredExpirationRule,
    Trade\Model\Trade as EloquentTrade,
};

use App\Foundation\Maybe;

class EloquentTradeRepository implements TradeRepositoryContract
{
    public function findByTradeNumber(TradeNumber $tradeNumber): ?ConfirmationRecord
    {
        // Query bindings stringify Stringable values anyway; the cast keeps the intent explicit.
        // @pest-mutate-ignore
        $eloquent = EloquentTrade::where('trade_number', (string) $tradeNumber)->first();

        return $eloquent
            ? new ConfirmationRecord(
                SecurityInfo::from(
                    $eloquent->security_number,
                    $eloquent->symbol,
                    $eloquent->description,
                    $eloquent->unit_type,
                    StoredExpirationRule::from(
                        $eloquent->unit_type,
                        $eloquent->expiration_date,
                        "Trade {$eloquent->trade_number}"
                    )
                ),
                $eloquent->trade_number,
                $eloquent->transaction_date,
                $eloquent->trade_action,
                $eloquent->position_effect,
                $eloquent->trade_quantity,
                $eloquent->unit_price,
                $eloquent->commission,
                $eloquent->us_tax,
                $eloquent->assigned_option,
            )
            : $eloquent;
    }

    public function insert(Confirmation $confirmation): void
    {
        $this
            ->toEloquent($confirmation)
            ->save();
    }

    private function toEloquent(Confirmation $confirmation): EloquentTrade
    {
        $eloquent = new EloquentTrade();

        $eloquent->security_number = $confirmation->getSecurityNumber();
        $eloquent->symbol = $confirmation->getSymbol();
        $eloquent->description = $confirmation->getDescription();
        $eloquent->trade_number = $confirmation->getTradeNumber();
        $eloquent->transaction_date = $confirmation->getTransactionDate();
        $eloquent->trade_action = $confirmation->getTradeAction();
        $eloquent->position_effect = $confirmation->getPositionEffect();
        $eloquent->trade_quantity = $confirmation->getTradeQuantity();
        $eloquent->unit_type = $confirmation->getUnitType();
        $eloquent->unit_price = $confirmation->getUnitPrice();
        $eloquent->commission = $confirmation->getCommission();
        $eloquent->us_tax = $confirmation->getUsTax();
        $eloquent->expiration_date = $confirmation->getSecurityInfo()->matchExpiration(
            onExpiresOn: fn (ExpirationDate $date) => Maybe::some($date),
            onNeverExpires: fn () => Maybe::none(),
        );
        $eloquent->assigned_option = $confirmation->getAssignedOption();
        
        return $eloquent;
    }
}
