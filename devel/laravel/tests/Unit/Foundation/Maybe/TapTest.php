<?php

namespace Tests\Unit\Foundation\Maybe;

use App\Foundation\{
    Maybe,
};

it('passes the value to the callback when there is one', function () {
    $received = null;

    Maybe::some('77JQD8')->tap(function ($value) use (&$received) {
        $received = $value;
    });

    expect($received)->toBe('77JQD8');
});

it('does not call the callback when there is no value', function () {
    $called = false;

    Maybe::none()->tap(function () use (&$called) {
        $called = true;
    });

    expect($called)->toBeFalse();
});

it('returns the same Maybe', function () {
    $some = Maybe::some('77JQD8');
    $none = Maybe::none();

    expect($some->tap(fn () => null))->toBe($some);
    expect($none->tap(fn () => null))->toBe($none);
});
