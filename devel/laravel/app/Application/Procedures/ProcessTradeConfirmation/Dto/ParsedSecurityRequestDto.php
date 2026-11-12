<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Dto;

use App\Application\Common\AbstractParsedRequestDto;

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Values\ExpirationDate,
    Values\UnitType,
};

use App\Domain\Security\ValueObjects\{
    Description,
};

use App\Foundation\{
    Collection,
    Maybe,
    Result
};

final class ParsedSecurityRequestDto extends AbstractParsedRequestDto
{
    /** @param Maybe<ExpirationDate> $expirationDate */
    private function __construct(
        public readonly SecurityNumber $securityNumber,
        public readonly Symbol $symbol,
        public readonly Description $description,
        public readonly UnitType $unitType,
        public readonly Maybe $expirationDate
    ) {}

    /** @return Result<ParsedSecurityRequestDto> */
    public static function fromValidatedSecurityDto(ValidatedSecurityDto $validatedDto): Result
    {
       $collection = Collection::from([
            'security_number'   => SecurityNumber::tryFrom($validatedDto->securityNumber),
            'symbol'            => Symbol::tryFrom($validatedDto->symbol),
            'description'       => Description::tryFrom($validatedDto->description),
            'unit_type'         => UnitType::tryFrom($validatedDto->unitType),
            'expiration_date'   => ExpirationDate::tryFromOrNone($validatedDto->expirationDate),
        ]);

        return self::processCollection($collection)->map(
            fn (array $values) => new self(
                $values['security_number'],
                $values['symbol'],
                $values['description'],
                $values['unit_type'],
                $values['expiration_date'],
            )
        );
    }
}
