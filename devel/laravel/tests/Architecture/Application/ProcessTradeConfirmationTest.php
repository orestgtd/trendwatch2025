<?php

namespace Tests\Architecture\Application;

// Calculation shouldn't reach into side effects
arch('services do not use projections')
    ->expect('App\Application\Procedures\ProcessTradeConfirmation\Services')
    ->not->toUse('App\Application\Procedures\ProcessTradeConfirmation\Projections');
