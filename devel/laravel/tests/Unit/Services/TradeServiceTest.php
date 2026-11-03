<?php

namespace Tests\Unit\Services;

use Tests\{
    Support\Builders\TradeRequestBuilder,
};

use App\Application\{
    Procedures\ProcessTradeConfirmation\Services\TradeService,
};

use App\Domain\{
    Confirmation\Outcome\NewConfirmationCreated,
    Kernel\SecurityInfo\SecurityInfo,
    Security\Expiration\ExpirationRule,
};

it('creates a new trade', function() {

    // Given a trade that is not already in the repository
    givenTradeIsNotFoundInRepository();

    // When we process a new trade

    $trade = TradeRequestBuilder::YYZ()->build();

    $securityInfo = SecurityInfo::from(
        $trade->securityNumber,
        $trade->symbol,
        $trade->description,
        $trade->unitType,
        ExpirationRule::neverExpires(),
    );

    /** @var TradeService $service */
    $service = app(TradeService::class);
    $result = $service->processConfirmationRequest(
        $trade, $securityInfo
    );
    expect($result)->toBeSuccessfulResult();

    // Then a new trade confirmation is created
    expect($result->getValue())->toBeInstanceOf(NewConfirmationCreated::class);
});
