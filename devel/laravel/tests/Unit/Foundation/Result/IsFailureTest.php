<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('tests failure result', function() {

    $error = 'failure message';

    $result = Result::failure($error);

    expect($result->isFailure())->toBeTrue();
    expect($result->getError())->toBe($error);
});
