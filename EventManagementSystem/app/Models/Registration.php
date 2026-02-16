<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    // Tell Laravel to use the correct table
    protected $table = 'eventregistrations';

    protected $fillable = [
        'event_id',
        'student_id',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function student()
    {
        return $this->belongsTo(Register::class, 'student_id');
    }

    public function waitlistEntry()
    {
        return $this->hasOne(EventWaitlist::class, 'registration_id');
    }
}