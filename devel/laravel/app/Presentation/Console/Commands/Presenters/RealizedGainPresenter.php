<?php

declare(strict_types=1);

namespace App\Presentation\Console\Commands\Presenters;

use App\Domain\RealizedGain\{
    Record\RealizedGainBasisRecord,
};

use App\Presentation\ViewModels\{
    RealizedGainRowViewModel,
    Values\MoneyView,
};

final class RealizedGainPresenter
{
    public function present(RealizedGainBasisRecord $record): RealizedGainRowViewModel
    {
        return new RealizedGainRowViewModel(
            securityNumber: (string) $record->securityNumber,
            realizationDate: (string) $record->realizationDate,
            positionType: (string) $record->positionType,
            baseQuantity: $record->baseQuantity->toInt(),
            tradeQuantity: $record->tradeQuantity->toInt(),
            unitType: (string) $record->unitType,
            cost: MoneyView::fromMonetary($record->cost),
            proceeds: MoneyView::fromMonetary($record->proceeds),
            reference: (string) $record->realizationSource,
        );
    }
}
