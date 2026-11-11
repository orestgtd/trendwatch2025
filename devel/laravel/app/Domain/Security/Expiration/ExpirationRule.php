<?php

declare(strict_types=1);

namespace App\Domain\Security\Expiration;

use App\Domain\{
    Kernel\Values\ExpirationDate,
    Kernel\Values\UnitType,
};

use App\Foundation\{
    Date,
    Maybe,
    Result,
};

final class ExpirationRule
{
    /** @param Maybe<ExpirationDate> $expirationDate */
    private function __construct(
        private readonly Maybe $expirationDate
    ) {}

    /**
     * @param Maybe<ExpirationDate> $expirationDate
     * @return Result<ExpirationRule>
     */
    public static function tryFor(UnitType $unitType, Maybe $expirationDate): Result
    {
        return $unitType->delegate(
            onContracts: fn () => $expirationDate->match(
                onSome: fn (ExpirationDate $date) => Result::success(self::expiresOn($date)),
                onNone: fn () => Result::failure('Contracts require an expiration date.'),
            ),
            onShares: fn () => Result::success(self::neverExpires()),
        );
    }

    public static function expiresOn(ExpirationDate $date): self
    {
        return new self(Maybe::some($date));
    }

    public static function neverExpires(): self
    {
        return new self(Maybe::none());
    }

    public function isExpiredAsOf(Date $asOf): bool
    {
        return $this->match(
            onExpiresOn: fn (ExpirationDate $date) => $date->isExpiredAsOf($asOf),
            onNeverExpires: fn () => false,
        );
    }

    /**
     * @template T
     * @param callable(ExpirationDate): T $onExpiresOn
     * @param callable(): T $onNeverExpires
     * @return T
     */
    public function match(callable $onExpiresOn, callable $onNeverExpires): mixed
    {
        return $this->expirationDate->match(
            onSome: $onExpiresOn,
            onNone: $onNeverExpires,
        );
    }

    public function __toString(): string
    {
        return $this->match(
            onExpiresOn: fn (ExpirationDate $date) => (string) $date,
            onNeverExpires: fn () => '',
        );
    }
}
