<?php

namespace Tests\Architecture\Domain;

arch('domain is framework-free')
    ->expect('App\Domain')
    ->not->toUse('Illuminate');

arch('domain does not depend on application')
    ->expect('App\Domain')
    ->not->toUse('App\Application');
