<?php

namespace Tests\Unit\Support\Helpers;

use Mockery;

trait MockTrait
{
    public static function mock(string $objectName, string $methodName, mixed $returnValue): void
    {
        $mock = Mockery::mock($objectName);
        app()->instance($objectName, $mock);

        $mock
            ->shouldReceive($methodName)
            ->andReturn($returnValue);
    }

    public static function mockWith(
        string $objectName,
        string $methodName,
        mixed $returnValue,
        callable $argumentMatcher,
    ): void {
        $mock = Mockery::mock($objectName);
        app()->instance($objectName, $mock);

        $mock
            ->shouldReceive($methodName)
            ->with(Mockery::on($argumentMatcher))
            ->andReturn($returnValue);
    }
}
