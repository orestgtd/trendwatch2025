<?php

namespace Tests\Unit\Domain\ValueObjects;

use App\Domain\{
    Kernel\Values\PositionType,
    RealizedGain\ValueObjects\RealizationSourceType,
};

dataset('allowed enum values', [
    'expiration source' => [RealizationSourceType::class, 'EXPIRATION'],
    'assignment source' => [RealizationSourceType::class, 'ASSIGNMENT'],
    'trade source' => [RealizationSourceType::class, 'TRADE'],
    'long position' => [PositionType::class, 'LONG'],
    'short position' => [PositionType::class, 'SHORT'],
]);

it('accepts each allowed value', function (string $class, string $value) {
    $result = $class::tryFrom($value);

    expect($result)->toBeSuccessfulResult();
    expect((string) $result->getValue())->toBe($value);
})->with('allowed enum values');

it('rejects an unknown value', function (string $class) {
    expect($class::tryFrom('UNKNOWN'))->toBeFailureResult();
})->with([
    'realization source type' => RealizationSourceType::class,
    'position type' => PositionType::class,
]);
