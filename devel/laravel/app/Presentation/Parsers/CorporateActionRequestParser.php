<?php

declare(strict_types=1);

namespace App\Presentation\Parsers;

use App\Application\Procedures\ProcessCorporateAction\Dto\{
    ParsedCorporateActionData,
    ValidatedCorporateActionDto,
};

use App\Foundation\Result;

final class CorporateActionRequestParser
{
    /**
     * Parse a normalized corporate action request into parsed corporate action data.
     *
     * @param string[] $request
     *
     * @return Result<ParsedCorporateActionData>
     */
    public function parse(array $request): Result
    {
        return ValidatedCorporateActionDto::fromArray($request)
            ->bind(fn (ValidatedCorporateActionDto $validated) => ParsedCorporateActionData::fromValidated($validated));
    }
}
