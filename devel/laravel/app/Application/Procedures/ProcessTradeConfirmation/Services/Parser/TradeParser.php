<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Services\Parser;

use App\Application\Procedures\ProcessTradeConfirmation\Dto\{
    ParsedTradeRequestDto,
    ValidatedTradeDto
};
use App\Foundation\Result;

final class TradeParser
{
    /**
     * @param string[] $input
     *
     * @return Result<ParsedTradeRequestDto>
     */
    public function parse(array $input): Result
    {
        return ValidatedTradeDto::fromArray($input)
            ->bind(fn(ValidatedTradeDto $validated) => ParsedTradeRequestDto::fromValidatedConfirmationDto($validated));
    }
}
