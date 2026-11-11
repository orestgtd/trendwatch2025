<?php

declare(strict_types=1);

namespace App\Application\Contracts;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Outcomes\TradeProcessingOutcomes,
};

interface TradePersistenceContract
{
    public function persist(TradeProcessingOutcomes $outcomes): void;
}
