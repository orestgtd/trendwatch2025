<?php

declare(strict_types=1);

namespace App\Domain\Security\Outcome;

use App\Domain\Security\{
    Model\Security,
    Outcome\AbstractSecurityOutcome,
};

final class NoChange extends AbstractSecurityOutcome
{
    // Widens the protected parent constructor; nothing reads a NoChange's security yet.
    // @pest-mutate-ignore
    public function __construct(
        Security $security,
    ) {
        parent::__construct(
            $security,
        );
    }
}
