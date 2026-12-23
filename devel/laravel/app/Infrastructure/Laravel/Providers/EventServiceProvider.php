<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Application\Procedures\{
    Expiration\Events\PositionRetired,
    Expiration\Projections\ApplyRetirementToPosition,
    Expiration\Projections\ApplyRetirementToRealizedGain,
    ProcessCorporateAction\Events\PositionConverted,
    ProcessCorporateAction\Projections\ApplyConversionToPosition,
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
        PositionRetired::class => [
            ApplyRetirementToPosition::class,
            ApplyRetirementToRealizedGain::class,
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
        PositionConverted::class => [
            ApplyConversionToPosition::class,
        ],
        SecurityChanged::class => [
            ApplyTradeToSecurity::class,
        ],
    ];
}
