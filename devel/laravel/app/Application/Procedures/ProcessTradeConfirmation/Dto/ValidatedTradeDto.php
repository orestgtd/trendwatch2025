<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Dto;

use App\Application\Common\AbstractValidatedDto;

final class ValidatedTradeDto extends AbstractValidatedDto
{
    private function __construct(
        public readonly string $securityNumber,
        public readonly string $symbol,
        public readonly string $description,
        public readonly string $tradeNumber,
        public readonly string $transactionDate,
        public readonly string $tradeAction,
        public readonly string $positionEffect,
        public readonly string $tradeQuantity,
        public readonly string $tradeUnitType,
        public readonly string $unitPrice,
        public readonly string $commission,
        public readonly string $usTax,
        public readonly ?string $expirationDate,
        public readonly ?string $assignedOption,
    ) {
    }

    /**
     * @return array<string>
     */
    protected static function requiredFields(): array
    {
        return [
            'security_number',
            'symbol',
            'description',
            'trade_number',
            'transaction_date',
            'trade_action',
            'position_effect',
            'trade_quantity',
            'unit_type',
            'unit_price',
            'commission',
            'us_tax',
        ];
    }

    /**
     * @param array<string> $allValues
     */
    protected static function build(array $allValues): self
    {
        return new self(
            $allValues['security_number'],
            $allValues['symbol'],
            $allValues['description'],
            $allValues['trade_number'],
            $allValues['transaction_date'],
            $allValues['trade_action'],
            $allValues['position_effect'],
            $allValues['trade_quantity'],
            $allValues['unit_type'],
            $allValues['unit_price'],
            $allValues['commission'],
            $allValues['us_tax'],
            $allValues['expiration_date'] ?? null,
            $allValues['assigned_option'] ?? null,
        );
    }
}
