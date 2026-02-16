<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSeating extends Model
{
    use HasFactory;

protected $table = 'event_seating';
    protected $fillable = [
        'event_id',
        'total_seats',
        'seats_booked',
        'waitlist_enabled',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class ,'event_id');
    }

    // Calculate available seats
    public function getAvailableSeatsAttribute()
    {
        return $this->total_seats - $this->seats_booked;
    }
}