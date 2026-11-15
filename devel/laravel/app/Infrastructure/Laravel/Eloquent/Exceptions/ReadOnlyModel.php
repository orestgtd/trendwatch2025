<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Exceptions;

final class ReadOnlyModel extends \LogicException
{
    public static function for(object $model): self
    {
        // @pest-mutate-ignore
        return new self(class_basename($model) . ' is read-only.');
    }
}
