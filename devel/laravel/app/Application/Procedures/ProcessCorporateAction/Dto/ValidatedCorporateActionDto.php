<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessCorporateAction\Dto;

use App\Application\Common\AbstractValidatedDto;

final class ValidatedCorporateActionDto extends AbstractValidatedDto
{
    private function __construct(
        public readonly string $actionDate,
        public readonly string $actionType,
        public readonly string $symbol,
        public readonly string $fromSecurityNumber,
        public readonly string $fromQuantity,
        public readonly string $toSecurityNumber,
        public readonly string $toQuantity,
        public readonly string $toDescription,
        public readonly string $amount,
    ) {
    }

    /**
     * @return array<string>
     */
    protected static function requiredFields(): array
    {
        return [
            'action_date',
            'action_type',
            'symbol',
            'from_security_number',
            'from_quantity',
            'to_security_number',
            'to_quantity',
            'to_description',
            'amount',
        ];
    }

    /**
     * @param array<string> $allValues
     */
    protected static function build(array $allValues): self
    {
        return new self(
            $allValues['action_date'],
            $allValues['action_type'],
            $allValues['symbol'],
            $allValues['from_security_number'],
            $allValues['from_quantity'],
            $allValues['to_security_number'],
            $allValues['to_quantity'],
            $allValues['to_description'],
            $allValues['amount'],
        );
    }
}
