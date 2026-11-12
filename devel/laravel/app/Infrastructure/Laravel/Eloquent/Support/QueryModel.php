<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\Support;

use App\Infrastructure\Laravel\Eloquent\Exceptions\ReadOnlyModel;

use Illuminate\Database\Eloquent\Model;

abstract class QueryModel extends Model
{
    public function save(array $options = []): bool
    {
        throw ReadOnlyModel::for($this);
    }

    public function delete(): ?bool
    {
        throw ReadOnlyModel::for($this);
    }
}
