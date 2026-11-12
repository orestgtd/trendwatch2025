<?php

declare(strict_types=1);

namespace App\Infrastructure\Laravel\Eloquent\EventStore\Model;

use Illuminate\Database\Eloquent\Model;

class EventStore extends Model
{
    protected $table = 'eventstore';

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    protected $fillable = [
        'aggregate_type',
        'aggregate_id',
        'version',
        'event_type',
        'payload',
        'external_id',
    ];
}
