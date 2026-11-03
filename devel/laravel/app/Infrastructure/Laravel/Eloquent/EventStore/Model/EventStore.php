<?php

namespace App\Infrastructure\Laravel\Eloquent\EventStore\Model;

use Illuminate\Database\Eloquent\Model;

class EventStore extends Model
{
    protected $table = 'eventstore';

    protected $fillable = [
        'aggregate_type',
        'aggregate_id',
        'version',
        'event_type',
        'payload',
        'external_id',
    ];
}
