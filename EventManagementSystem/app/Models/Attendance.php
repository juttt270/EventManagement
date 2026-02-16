<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendance';
    protected $fillable = [
        'event_id',
        'student_id',
        'attended',
        'marked_at',
    ];

    protected $casts = [
        'attended' => 'boolean',
        'marked_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function student()
    {
        return $this->belongsTo(Register::class, 'student_id');
    }

    public function certificate()
    {
        return $this->hasOne(\App\Models\Certificate::class, 'student_id', 'student_id')->where('event_id', $this->event_id);
    }
}
