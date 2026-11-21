<?php

declare(strict_types=1);

namespace App\Presentation\Parsers;

use App\Application\Procedures\ProcessTradeConfirmation\{
    Dto\ParsedSecurityRequestDto,
    Dto\ParsedTradeData,
    Dto\ParsedTradeRequestDto,
    Services\Parser\TradeParser,
    Services\Parser\SecurityParser,
};

use App\Foundation\Result;

final class TradeRequestParser
{
    public function __construct(
        private SecurityParser $securityParser,
        private TradeParser $tradeParser,
    ) {}

    /**
     * Parse a normalized trade request into parsed trade data.
     *
     * @param string[] $request
     *
     * @return Result<ParsedTradeData>
     */
    public function parse(array $request): Result
    {
        return $this->tradeParser->parse($request)->bind(
            fn (ParsedTradeRequestDto $trade) => $this->securityParser->parse($request)->map(
                fn (ParsedSecurityRequestDto $security) => new ParsedTradeData($trade, $security)
            )
        );
    }
}