<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('match callback on success path', function() {

    $onSuccessCalled = false;
    $onFailureCalled = false;

    $in = 42;
    $outSuccess = 100;
    $outFailure = 0;

    $onSuccess = function() use (&$onSuccessCalled, $outSuccess) {
        $onSuccessCalled = true;
        return $outSuccess;
    };

    $onFailure = function() use (&$onFailureCalled, $outFailure) {
        $onFailureCalled = true;
        return $outFailure;
    };

    $matched = Result::success($in)->match(
        onSuccess: $onSuccess,
        onFailure: $onFailure
    );

    expect($matched)->toBe($outSuccess);
    expect($onSuccessCalled)->toBeTrue();
    expect($onFailureCalled)->toBeFalse();
});

it('match callback on failure path', function() {

    $onSuccessCalled = false;
    $onFailureCalled = false;

    $error = 'failed';
    $outSuccess = 100;
    $outFailure = 0;

    $onSuccess = function() use (&$onSuccessCalled, $outSuccess) {
        $onSuccessCalled = true;
        return $outSuccess;
    };

    $onFailure = function() use (&$onFailureCalled, $outFailure) {
        $onFailureCalled = true;
        return $outFailure;
    };

    $matched = Result::failure($error)->match(
        onSuccess: $onSuccess,
        onFailure: $onFailure
    );

    expect($matched)->toBe($outFailure);
    expect($onSuccessCalled)->toBeFalse();
    expect($onFailureCalled)->toBeTrue();
});
