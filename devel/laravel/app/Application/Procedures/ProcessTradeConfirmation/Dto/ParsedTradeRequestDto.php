<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Dto;

use App\Application\Common\AbstractParsedRequestDto;

use App\Domain\Confirmation\ValueObjects\{
    Commission,
    PositionEffect,
    TradeAction,
    TradeQuantity,
    UnitPrice,
    UsTax,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Identifiers\TradeNumber,
    Values\ExpirationDate,
    Values\TransactionDate,
    Values\UnitType,
};

use App\Domain\Security\{
    ValueObjects\Description,
};

use App\Foundation\{
    Collection,
    Maybe,
    Result
};

final class ParsedTradeRequestDto extends AbstractParsedRequestDto
{
    private function __construct(
        public readonly SecurityNumber $securityNumber,
        public readonly Symbol $symbol,
        public readonly Description $description,
        public readonly UnitType $unitType,
        /** @var Maybe<ExpirationDate> */
        public readonly Maybe $expirationDate,
        public readonly TradeNumber $tradeNumber,
        public readonly TransactionDate $transactionDate,
        public readonly TradeAction $tradeAction,
        public readonly PositionEffect $positionEffect,
        public readonly TradeQuantity $tradeQuantity,
        public readonly UnitPrice $unitPrice,
        public readonly Commission $commission,
        public readonly UsTax $usTax,
        /** @var Maybe<SecurityNumber> */
        public readonly Maybe $assignedOption,
    ) {}

    /** @return Result<self> */
    public static function fromValidatedConfirmationDto(ValidatedTradeDto $validatedDto): Result
    {
        $collection = Collection::from([
            'security_number'  => SecurityNumber::tryFrom($validatedDto->securityNumber),
            'symbol'           => Symbol::tryFrom($validatedDto->symbol),
            'description'      => Description::tryFrom($validatedDto->description),
            'trade_number'     => TradeNumber::tryFrom($validatedDto->tradeNumber),
            'transaction_date' => TransactionDate::tryFrom($validatedDto->transactionDate),
            'trade_action'     => TradeAction::tryFrom($validatedDto->tradeAction),
            'position_effect'  => PositionEffect::tryFrom($validatedDto->positionEffect),
            'trade_quantity'   => self::parseTradeQuantity($validatedDto->tradeQuantity),
            'trade_unit_type'  => UnitType::tryFrom($validatedDto->tradeUnitType),
            'unit_price'       => UnitPrice::tryFrom($validatedDto->unitPrice),
            'commission'       => Commission::tryFromOrZero($validatedDto->commission),
            'us_tax'           => UsTax::tryFromOrZero($validatedDto->usTax),
            'expiration_date'  => ExpirationDate::tryFromOrNone($validatedDto->expirationDate),
            'assigned_option'  => self::parseAssignedOption($validatedDto->assignedOption),
        ]);

        return self::processCollection($collection)
            ->map(self::fromParsedValues(...));
    }

    /** @param array<string, mixed> $values */
    private static function fromParsedValues(array $values): self
    {
        return new self(
            $values['security_number'],
            $values['symbol'],
            $values['description'],
            $values['trade_unit_type'],
            $values['expiration_date'],
            $values['trade_number'],
            $values['transaction_date'],
            $values['trade_action'],
            $values['position_effect'],
            $values['trade_quantity'],
            $values['unit_price'],
            $values['commission'],
            $values['us_tax'],
            $values['assigned_option'],
        );
    }

    /** @return Result<TradeQuantity> */
    private static function parseTradeQuantity(string $value): Result
    {
        return self::parseInteger($value)->bind(
            fn (int $quantity) => TradeQuantity::tryFrom($quantity)
        );
    }

    /** @return Result<int> */
    private static function parseInteger(string $value): Result
    {
        $integer = filter_var($value, FILTER_VALIDATE_INT);

        return $integer === false
            ? Result::failure("Invalid integer value: {$value}")
            : Result::success($integer);
    }

    /** @return Result<Maybe<SecurityNumber>> */
    private static function parseAssignedOption(?string $value): Result
    {
        return ($value === null || $value === '')
            ? Result::success(Maybe::none())
            : SecurityNumber::tryFrom($value)->map(
                fn (SecurityNumber $option) => Maybe::some($option)
            );
    }
}
