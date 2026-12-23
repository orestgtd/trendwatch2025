<?php

namespace Tests\Support;

/** @method \Illuminate\Testing\TestResponse postJson(string $uri, array $data = [], array $headers = [], int $options = 0) */
trait CorporateActionsApiGivenWhenThen
{
    use ApiGivenWhenThen;

    abstract public function postJson(mixed $uri, array $data = [], array $headers = [], $options = 0);

    protected array $corporateActionPayload = [];

    /** ---------------- GIVEN ---------------- */

    protected function givenCorporateActionData(array $action): void
    {
        $this->corporateActionPayload = $action;
    }

    /** ---------------- WHEN ---------------- */

    protected function whenSubmittingCorporateActions(): void
    {
        $this->response = $this->postJson('/api/beta/corporate_actions/import', $this->corporateActionPayload);
    }
}
