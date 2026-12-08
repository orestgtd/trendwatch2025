<?php

namespace Tests\Unit\Support\Helpers;

use App\Application\Reports\{
    GetActivePositions,
    GetExpirablePositions,
    GetRealizedGains,
};

use App\Foundation\Date;

class MockHandler
{
    use MockTrait;

    public static function handleActivePositions(mixed $result): void
    {
        static::mock(
            GetActivePositions::class,
            'handle',
            $result
        );
    }

    public static function handleExpirablePositions(mixed $result): void
    {
        static::mock(
            GetExpirablePositions::class,
            'handle',
            $result
        );
    }

    public static function handleExpirablePositionsAsOf(string $asOf, mixed $result): void
    {
        static::mockWith(
            GetExpirablePositions::class,
            'handle',
            $result,
            fn (Date $date) => $date->equalTo($asOf),
        );
    }

    public static function handleRealizedGains(mixed $result): void
    {
        static::mock(
            GetRealizedGains::class,
            'handle',
            $result
        );
    }
}
