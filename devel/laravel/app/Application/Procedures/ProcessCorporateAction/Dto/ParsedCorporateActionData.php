<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction\Dto;

use App\Application\{
    Common\AbstractParsedRequestDto,
};

use App\Domain\{
    Confirmation\ValueObjects\CostAmount,
    Kernel\Identifiers\SecurityNumber,
    Kernel\Identifiers\Symbol,
    Kernel\Values\TransactionDate,
    Position\Active\ValueObjects\ActivePositionQuantity,
    Security\ValueObjects\Description,
};

use App\Foundation\{
    Collection,
    Result,
};

final class ParsedCorporateActionData extends AbstractParsedRequestDto
{
    private function __construct(
        public readonly TransactionDate $actionDate,
        public readonly Symbol $symbol,
        public readonly SecurityNumber $fromSecurityNumber,
        public readonly ActivePositionQuantity $fromQuantity,
        public readonly SecurityNumber $toSecurityNumber,
        public readonly ActivePositionQuantity $toQuantity,
        public readonly Description $toDescription,
        public readonly CostAmount $amount,
    ) {}

    /** @return Result<self> */
    public static function fromValidated(ValidatedCorporateActionDto $validatedDto): Result
    {
        $collection = Collection::from([
            'action_date'          => TransactionDate::tryFrom($validatedDto->actionDate),
            'action_type'          => self::parseActionType($validatedDto->actionType),
            'symbol'               => Symbol::tryFrom($validatedDto->symbol),
            'from_security_number' => SecurityNumber::tryFrom($validatedDto->fromSecurityNumber),
            'from_quantity'        => self::parseActivePositionQuantity($validatedDto->fromQuantity),
            'to_security_number'   => SecurityNumber::tryFrom($validatedDto->toSecurityNumber),
            'to_quantity'          => self::parseActivePositionQuantity($validatedDto->toQuantity),
            'to_description'       => Description::tryFrom($validatedDto->toDescription),
            'amount'               => CostAmount::tryFrom($validatedDto->amount),
        ]);

        return self::processCollection($collection)
            ->map(self::fromParsedValues(...));
    }

    /** @param array<string, mixed> $values */
    private static function fromParsedValues(array $values): self
    {
        return new self(
            $values['action_date'],
            $values['symbol'],
            $values['from_security_number'],
            $values['from_quantity'],
            $values['to_security_number'],
            $values['to_quantity'],
            $values['to_description'],
            $values['amount'],
        );
    }

    /** @return Result<string> */
    private static function parseActionType(string $value): Result
    {
        return $value === 'REVERSE_SPLIT'
            ? Result::success($value)
            : Result::failure("Unsupported corporate action type: {$value}");
    }

    /** @return Result<ActivePositionQuantity> */
    private static function parseActivePositionQuantity(string $value): Result
    {
        return self::parseInteger($value)->bind(
            fn (int $quantity) => ActivePositionQuantity::tryFrom($quantity)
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
}
