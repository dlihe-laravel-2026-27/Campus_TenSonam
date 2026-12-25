<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'club_id', 'title', 'description', 'venue', 'event_date', 'event_time', 'capacity'
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}