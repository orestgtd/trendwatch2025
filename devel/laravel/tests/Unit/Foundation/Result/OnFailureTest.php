<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('on failure callback is called in failure path', function() {

    $onFailureCalled = false;

    $onFailureCallback = function() use (&$onFailureCalled) {
        $onFailureCalled = true;
    };

    Result::failure('failure message')
        ->onFailure($onFailureCallback);

    expect($onFailureCalled)->toBeTrue();
});

it('on failure callback is skipped in success path', function() {

    $onFailureCalled = false;

    $onFailureCallback = function() use (&$onFailureCalled) {
        $onFailureCalled = true;
    };

    Result::success(100)
        ->onFailure($onFailureCallback);

    expect($onFailureCalled)->toBeFalse();
});

it('on failure callback receives the error message', function() {

    $receivedError = null;

    $onFailureCallback = function(string $error) use (&$receivedError) {
        $receivedError = $error;
    };

    Result::failure('failure message')
        ->onFailure($onFailureCallback);

    expect($receivedError)->toBe('failure message');
});
