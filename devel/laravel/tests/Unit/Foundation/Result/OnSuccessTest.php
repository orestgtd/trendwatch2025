<?php

namespace Tests\Unit\Foundation\Result;

use App\Foundation\{
    Result,
};

it('on success callback is called in success path', function() {

    $onSuccessCalled = false;

    $onSuccessCallback = function() use (&$onSuccessCalled) {
        $onSuccessCalled = true;
    };

    Result::success(100)
        ->onSuccess($onSuccessCallback);

    expect($onSuccessCalled)->toBeTrue();
});

it('on success callback is skipped in failure path', function() {

    $onSuccessCalled = false;

    $onSuccessCallback = function() use (&$onSuccessCalled) {
        $onSuccessCalled = true;
    };

    Result::failure('error message')
        ->onSuccess($onSuccessCallback);

    expect($onSuccessCalled)->toBeFalse();
});
