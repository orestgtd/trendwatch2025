<?php

namespace Tests\Unit\Domain\ValueObjects;

use Tests\Support\Fixtures\ProbeStringValue;

it('trims surrounding whitespace', function () {

    $result = ProbeStringValue::tryFrom('  value  ');

    expect($result)->toBeSuccessfulResult();
    expect((string) $result->getValue())->toBe('value');
});

it('rejects whitespace-only values', function () {
    expect(ProbeStringValue::tryFrom('   '))->toBeFailureResult();
});
