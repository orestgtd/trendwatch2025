<?php

namespace Tests\Support;

use Illuminate\Testing\TestResponse;

trait ApiGivenWhenThen
{
    protected TestResponse $response;

    protected function thenTheResponseIsSuccessful(): void
    {
        $this->response->assertStatus(200);
    }

    protected function thenTheResponseFails(int $code = 422): void
    {
        $this->response->assertStatus($code);
    }
}
