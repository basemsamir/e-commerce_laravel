<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    protected $fillable = [
        'title',
        'image',
        'event_datetime',
        'description',
        'user_id',
    ];

    /**
     * Return the event date and time as a Carbon instance.
     */
    protected function eventDatetime(): Attribute
    {
        return Attribute::make(
            get: fn ($datetime) => Carbon::parse($datetime),
        );
    }
}
