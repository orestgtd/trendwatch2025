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
}
