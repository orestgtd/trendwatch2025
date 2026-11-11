<?php

declare(strict_types=1);

namespace App\Domain\Security\Model;

use App\Domain\{
    Kernel\SecurityInfo\SecurityInfo,
    Security\Model\Security,
    Security\ValueObjects\Variations\VariationsInterface,
};

final class OptionSecurity extends Security
{
    public static function create(
        SecurityInfo $securityInfo,
        VariationsInterface $variations,
    ): self {

        return new self(
            $securityInfo,
            $variations,
        );
    }
}
