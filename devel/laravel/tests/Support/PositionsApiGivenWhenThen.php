<?php

namespace Tests\Support;

/** @method \Illuminate\Testing\TestResponse postJson(string $uri, array $data = [], array $headers = [], int $options = 0) */
trait PositionsApiGivenWhenThen
{
    use ApiGivenWhenThen;

    /** ---------------- WHEN ---------------- */

    protected function whenExpiringPositions(string $asOf): void
    {
        $this->response = $this->postJson('/api/beta/positions/expire', ['asof' => $asOf]);
    }

    /** ---------------- THEN ---------------- */

    protected function thenTheExpiredCountIs(int $expected): void
    {
        $this->response->assertJsonPath('data.expired_count', $expected);
    }
}
