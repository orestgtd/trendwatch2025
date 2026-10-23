<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('binds callback on success path', function() {

    $called = false;
    $in = 42;
    $out = 69;

    $callback = function() use (&$called, $out): Result {
        $called = true;
        return Result::success($out);
    };

    $result = Result::success($in)->bind($callback);

    expect($result->isSuccess())->toBeTrue();
    expect($called)->toBeTrue();
    expect($result->getValue())->toBe($out);
});

it('does not bind callback on failure path', function() {

    $called = false;
    $error = 'error message';

    $callback = function() use (&$called) {
        $called = true;
    };

    $result = Result::failure($error)->bind($callback);

    expect($result->isFailure())->toBeTrue();
    expect($result->getError())->toBe($error);
    expect($called)->toBeFalse();
});
