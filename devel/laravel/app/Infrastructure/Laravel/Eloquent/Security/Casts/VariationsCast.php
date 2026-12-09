<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Security\Casts;

use App\Domain\Security\ValueObjects\Description;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

use App\Domain\Security\ValueObjects\Variations\{
    NoVariations,
    Variations,
    VariationsInterface,
};

/** @implements CastsAttributes<VariationsInterface, VariationsInterface> */
final class VariationsCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): VariationsInterface
    {
        return $this->decode($value);
    }

    /**
     * @param VariationsInterface $value
     * @return array<string, string|null>
     */
    public function set($model, string $key, $value, array $attributes): array
    {
        return $this->encode($key, $value);
    }

    private function decode(?string $value): VariationsInterface
    {
        if (is_null($value)) {
            return NoVariations::create();
        }

        // Variations are stored as a JSON list, which decodes to an array either way.
        // @pest-mutate-ignore
        $decoded = json_decode($value, true);

        return is_array($decoded)
            ? Variations::fromStrings($decoded)
            : NoVariations::create();
    }

    /** @return array<string, string|null> */
    private function encode(string $key, VariationsInterface $variations): array
    {
        $descriptions = array_map(
            fn (Description $variation) => (string) $variation,
            $variations->all(),
        );

        return [
            $key =>
                $descriptions === []
                ? null
                : json_encode($descriptions, JSON_THROW_ON_ERROR)
        ];
    }
}
