<?php

declare(strict_types=1);

namespace App\Application\Procedures\ProcessTradeConfirmation\Projections;

use App\Application\Contracts\{
    SecurityRepositoryContract,
};

use App\Application\Procedures\{
    ProcessTradeConfirmation\Events\SecurityChanged,
};

use App\Domain\Security\Outcome\{
    NewSecurityCreated,
    NoChange,
    SecurityOutcome,
    VariationAdded,
};

final class ApplyTradeToSecurity
{
    public function __construct(
        private readonly SecurityRepositoryContract $repository,
    ) {}

    public function handle(SecurityChanged $event): void
    {
        $this->persistOutcome($event->outcome);
    }

    private function persistOutcome(SecurityOutcome $outcome): void
    {
        match(get_class($outcome)) {
            NoChange::class => null,
            NewSecurityCreated::class => $this->repository->insert($outcome->getSecurity()),
            VariationAdded::class => $this->repository->updateVariations(
                $outcome->getSecurity()->getSecurityNumber(),
                $outcome->getSecurity()->getVariations()),
            default => null,
        };
    }
}
