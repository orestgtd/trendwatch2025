<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('maps callback on success path', function() {

    $called = false;
    $in = 42;
    $out = 69;

    $callback = function() use (&$called, $out): int {
        $called = true;
        return $out;
    };

    $result = Result::success($in)->map($callback);

    expect($result->isSuccess())->toBeTrue();
    expect($called)->toBeTrue();
    expect($result->getValue())->toBe($out);
});

it('does not map callback on failure path', function() {

    $called = false;
    $error = 'error message';

    $callback = function() use (&$called) {
        $called = true;
    };

    $result = Result::failure($error)->map($callback);

    expect($result->isFailure())->toBeTrue();
    expect($result->getError())->toBe($error);
    expect($called)->toBeFalse();
});
