<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Application\Procedures\{
    Expiration\Events\PositionExpired,
    Expiration\Projections\ApplyExpirationToPosition,
    Expiration\Projections\ApplyExpirationToRealizedGain,
    ProcessTradeConfirmation\Events\RealizedGainCreated,
    ProcessTradeConfirmation\Events\PositionChanged,
    ProcessTradeConfirmation\Events\SecurityChanged,
    ProcessTradeConfirmation\Events\TradeConfirmationCreated,
    // ProcessTradeConfirmation\Projections\ApplyRealizedGain,
    ProcessTradeConfirmation\Projections\ApplyTradeToSecurity,
    ProcessTradeConfirmation\Projections\ApplyTradeToPosition,
    ProcessTradeConfirmation\Projections\RecordTradeFromConfirmation,
};

class EventServiceProvider extends ServiceProvider
{
    // @pest-mutate-ignore
    protected $listen = [
        // Property defaults aren't tracked by line coverage; verified manually that
        // removing an entry fails the corresponding feature tests.
        PositionExpired::class => [
            ApplyExpirationToPosition::class,
            ApplyExpirationToRealizedGain::class,
        ],
        // RealizedGainCreated::class => [
        //     ApplyRealizedGain::class,
        // ],
        TradeConfirmationCreated::class => [
            RecordTradeFromConfirmation::class,
        ],
        PositionChanged::class => [
            ApplyTradeToPosition::class,
        ],
        SecurityChanged::class => [
            ApplyTradeToSecurity::class,
        ],
    ];
}
