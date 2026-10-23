<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('tests success path', function() {

    $answer = 42;

    $result = Result::success($answer);

    expect($result->isSuccess())->toBeTrue();
    expect($result->getValue())->toBe($answer);
});
