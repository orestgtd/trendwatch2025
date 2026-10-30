<?php

namespace Tests\Architecture\Domain;

use App\Domain\Confirmation\Model\Confirmation;

arch('confirmation does not know about positions')
    ->expect('App\Domain\Confirmation')
    ->not->toUse('App\Domain\Position');

arch('confirmation is immutable')
    ->expect(Confirmation::class)
    ->toBeReadonly();
