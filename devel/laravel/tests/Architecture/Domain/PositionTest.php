<?php

namespace Tests\Architecture\Domain;

use App\Domain\Position\Model\{
    Position,
    ShortPosition,
    LongPosition,
};

arch('bases stay inside the position model')
    ->expect('App\Domain\Position\Model\Basis')
    ->toOnlyBeUsedIn('App\Domain\Position\Model');

arch('position subclasses are final')
    ->expect([LongPosition::class, ShortPosition::class])
    ->toBeFinal()
    ->toExtend(Position::class);
