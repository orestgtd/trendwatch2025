<?php

namespace App\Infrastructure\Laravel\Eloquent\Exceptions;

final class ReadOnlyModel extends \LogicException
{
    public static function for(object $model): self
    {
        return new self(class_basename($model) . ' is read-only.');
    }
}
