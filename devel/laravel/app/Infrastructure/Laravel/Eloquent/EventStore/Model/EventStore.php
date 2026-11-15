<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\EventStore\Model;

use Illuminate\Database\Eloquent\Model;

class EventStore extends Model
{
    protected $table = 'eventstore';

    // @pest-mutate-ignore
    protected $casts = [
        'occurred_at' => 'datetime',
    ];
}
