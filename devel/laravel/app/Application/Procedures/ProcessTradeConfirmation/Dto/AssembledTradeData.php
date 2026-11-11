<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Dto;

use App\Domain\{
    Kernel\Identifiers\SecurityNumber,
    Kernel\SecurityInfo\SecurityInfo,
    Security\Expiration\ExpirationRule,
};

use App\Foundation\Result;

final class AssembledTradeData
{
    private function __construct(
        public readonly SecurityInfo $securityInfo,
        public readonly ParsedTradeRequestDto $trade,
        public readonly ParsedSecurityRequestDto $security,
    ) {}

    public function getSecurityNumber(): SecurityNumber {
        return $this->securityInfo->securityNumber;
    }

    /** @return Result<self> */
    public static function tryFrom(ParsedTradeData $parsed): Result
    {
        $trade = $parsed->trade;

        return ExpirationRule::tryFor($trade->unitType, $trade->expirationDate)->map(
            fn (ExpirationRule $expirationRule) => new self(
                SecurityInfo::from(
                    $trade->securityNumber,
                    $trade->symbol,
                    $trade->description,
                    $trade->unitType,
                    $expirationRule,
                ),
                $parsed->trade,
                $parsed->security,
            )
        );
    }
}
