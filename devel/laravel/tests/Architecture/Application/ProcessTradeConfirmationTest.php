<?php

namespace Tests\Architecture\Application;

// Calculation shouldn't reach into side effects
arch('services do not use projections')
    ->expect('App\Application\Procedures\ProcessTradeConfirmation\Services')
    ->not->toUse('App\Application\Procedures\ProcessTradeConfirmation\Projections');

arch('projections persist given outcomes and do not look up state')
    ->expect('App\Application\Procedures\ProcessTradeConfirmation\Projections')
    ->not->toUse('App\Application\Procedures\ProcessTradeConfirmation\Lookups');
