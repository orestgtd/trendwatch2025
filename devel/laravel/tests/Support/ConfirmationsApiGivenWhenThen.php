<?php

namespace Tests\Support;

/** @method \Illuminate\Testing\TestResponse postJson(string $uri, array $data = [], array $headers = [], int $options = 0) */
trait ConfirmationsApiGivenWhenThen
{
    use ApiGivenWhenThen;

    abstract public function postJson(mixed $uri, array $data = [], array $headers = [], $options = 0);

    protected array $tradePayload = [];

    /** ---------------- GIVEN ---------------- */

    protected function givenTradeData(array $trades): void
    {
        $this->tradePayload = $trades;
    }

    /** ---------------- WHEN ---------------- */

    protected function whenSubmittingTrades(): void
    {
        $this->response = $this->postJson('/api/beta/trades/import', $this->tradePayload);
    }
}
