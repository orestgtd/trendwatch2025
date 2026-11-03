<?php

namespace App\Presentation\Presenters;

use App\Domain\{
    Kernel\Values\ExpirationDate,
    Position\Model\Position,
};

use App\Presentation\ViewModels\{
    PositionRowViewModel,
    Values\ExpirationView,
    Values\MoneyView,
};

use App\Foundation\Date;

final class PositionPresenter
{
    public function present(Position $position): PositionRowViewModel
    {
        $expiration = $position->matchExpiration(
            onExpiresOn: fn (ExpirationDate $date) => (string) $date,
            onNeverExpires: fn () => '',
        );

        return new PositionRowViewModel(
            securityNumber: $position->getSecurityNumber(),
            symbol: $position->getSymbol(),
            positionType: $position->getPositionType(),
            quantity: $position->getPositionQuantity()->toInt(),

            cost: new MoneyView(
                $position->getTotalCost()->getCurrency()->getValue(),
                (string) $position->getTotalCost()->getAmount(),
            ),
            proceeds: new MoneyView(
                $position->getTotalProceeds()->getCurrency()->getValue(),
                (string) $position->getTotalProceeds()->getAmount(),
            ),
            expiration: new ExpirationView(
                value: $expiration,
                isExpired: $position->isExpiredAsOf(Date::today()),
            ),
        );
    }
}
