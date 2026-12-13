<?php

declare(strict_types=1);

namespace App\Domain\Confirmation\Model;

use App\Domain\Calculations\{
    NetCost,
    NetProceeds,
    TradeBrokerFees,
    TransactionValue,
};

use App\Domain\Confirmation\ValueObjects\{
    CostAmount,
    PositionEffect,
    ProceedsAmount,
    TradeAction,
    TradeQuantity,
    UnitPrice,
    Commission,
    UsTax,
};

use App\Domain\Kernel\{
    Identifiers\SecurityNumber,
    Identifiers\Symbol,
    Identifiers\TradeNumber,
    SecurityInfo\SecurityInfo,
    SecurityInfo\SecuritySnapshot,
    Values\TransactionDate,
    Values\UnitType,
};

use App\Domain\Security\{
    ValueObjects\Description,
};

use App\Foundation\Maybe;

final readonly class Confirmation
{
    /** @param Maybe<SecurityNumber> $assignedOption */
    private function __construct(
        private SecurityInfo $securityInfo,
        private TradeNumber $tradeNumber,
        private TransactionDate $transactionDate,
        private TradeAction $tradeAction,
        private PositionEffect $positionEffect,
        private TradeQuantity $tradeQuantity,
        private UnitPrice $unitPrice,
        private Commission $commission,
        private UsTax $usTax,
        private Maybe $assignedOption,
    ) {}

    /** @param Maybe<SecurityNumber> $assignedOption */
    public static function create(
        SecurityInfo $securityInfo,
        TradeNumber $tradeNumber,
        TransactionDate $transactionDate,
        TradeAction $tradeAction,
        PositionEffect $positionEffect,
        TradeQuantity $tradeQuantity,
        UnitPrice $unitPrice,
        Commission $commission,
        UsTax $usTax,
        Maybe $assignedOption,
    ): self {
        return new self(
            $securityInfo,
            $tradeNumber,
            $transactionDate,
            $tradeAction,
            $positionEffect,
            $tradeQuantity,
            $unitPrice,
            $commission,
            $usTax,
            $assignedOption,
        );
    }

    public function getSecurityInfo() : SecurityInfo { return $this->securityInfo; }
    public function getCommission(): Commission { return $this->commission; }
    public function getSecurityNumber(): SecurityNumber { return $this->securityInfo->securityNumber; }
    public function getSymbol(): Symbol { return $this->securityInfo->symbol; }
    public function getDescription(): Description { return $this->securityInfo->canonicalDescription; }
    public function getTradeNumber(): TradeNumber { return $this->tradeNumber; }
    public function getTransactionDate(): TransactionDate { return $this->transactionDate; }
    public function getPositionEffect(): PositionEffect { return $this->positionEffect; }
    public function getTradeAction(): TradeAction { return $this->tradeAction; }
    public function getTradeQuantity(): TradeQuantity { return $this->tradeQuantity; }
    public function getUnitPrice(): UnitPrice { return $this->unitPrice; }
    public function getUnitType(): UnitType { return $this->securityInfo->unitType; }
    public function getUsTax(): UsTax { return $this->usTax; }

    /** @return Maybe<SecurityNumber> */
    public function getAssignedOption(): Maybe { return $this->assignedOption; }

    public function securitySnapshot(): SecuritySnapshot
    {
        return SecuritySnapshot::from(
            $this->getSecurityNumber(),
            $this->getSymbol(),
            $this->getDescription(),
        );
    }
 
    public function netCost(): CostAmount
    {
        $totalBrokerFees = TradeBrokerFees::calculate(
            $this->commission,
            $this->usTax
        );

        $grossTransactionFees = TransactionValue::calculate(
            $this->tradeQuantity,
            $this->getUnitType(),
            $this->unitPrice
        );

        return NetCost::calculate($grossTransactionFees->toCost(), $totalBrokerFees);
    }

    public function netProceeds(): ProceedsAmount
    {
        $totalBrokerFees = TradeBrokerFees::calculate(
            $this->commission,
            $this->usTax
        );

        $grossTransactionFees = TransactionValue::calculate(
            $this->tradeQuantity,
            $this->getUnitType(),
            $this->unitPrice
        );

        return NetProceeds::calculate($grossTransactionFees->toProceeds(), $totalBrokerFees);
    }

    /**
     * @template T
     * @param callable(Confirmation):T $onBuyToOpen
     * @param callable(Confirmation):T $onBuyToClose
     * @param callable(Confirmation):T $onSellToOpen
     * @param callable(Confirmation):T $onSellToClose
     * @return T
     */
    public function matchOrderAction(
        callable $onBuyToOpen,
        callable $onBuyToClose,
        callable $onSellToOpen,
        callable $onSellToClose,
    ): mixed {
        return $this->matchPositionEffect(
            onOpen: fn () => $this->matchTradeAction(
                onBuy: fn () => $onBuyToOpen($this),
                onSell: fn () => $onSellToOpen($this),
            ),
            onClose: fn () => $this->matchTradeAction(
                onBuy: fn () => $onBuyToClose($this),
                onSell: fn () => $onSellToClose($this),
            ),
        );
    }

    /**
     * @template T
     * @param callable(Confirmation):T $onOpen
     * @param callable(Confirmation):T $onClose
     * @return T
     */
    public function matchPositionEffect(callable $onOpen, callable $onClose)
    {
        return match ($this->positionEffect->value()) {
            PositionEffect::OPEN => $onOpen($this),
            PositionEffect::CLOSE => $onClose($this),
            default => throw new \LogicException("Unhandled PositionEffect: {$this->positionEffect->value()}"),
        };
    }

    /**
     * @template T
     * @param callable(Confirmation):T $onBuy
     * @param callable(Confirmation):T $onSell
     * @return T
     */
    public function matchTradeAction(callable $onBuy, callable $onSell)
    {
        return match ($this->tradeAction->value()) {
            TradeAction::BUY => $onBuy($this),
            TradeAction::SELL => $onSell($this),
            default => throw new \LogicException("Unhandled TradeAction: {$this->tradeAction->value()}"),
        };
    }

    /**
     * @template T
     * @param callable(): T $onNone
     * @param callable(SecurityNumber): T $onSome
     * @return T
     */
    public function matchAssignedOption(callable $onNone, callable $onSome): mixed
    {
        return $this->assignedOption->match(onSome: $onSome, onNone: $onNone);
    }
}
