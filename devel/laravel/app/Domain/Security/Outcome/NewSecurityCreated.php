<?php

declare(strict_types=1);

namespace App\Domain\Security\Outcome;

use App\Domain\Security\{
    Model\Security,
    Outcome\AbstractSecurityOutcome,
};

final class NewSecurityCreated extends AbstractSecurityOutcome
{
    public function __construct(
        Security $security,
    ) {
        parent::__construct(
            $security,
        );
    }
}
