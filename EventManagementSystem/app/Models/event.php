<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'date',
        'time',
        'venue',
        'organizer_id',
        'banner_image',
        'max_participants',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationships
    public function organizer()
    {
        return $this->belongsTo(Register::class, 'id');
    }

    public function seating()
    {
        return $this->hasOne(eventSeating::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function waitlist()
    {
        return $this->hasMany(eventWaitlist::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function media()
    {
        return $this->hasMany(MediaGallery::class);
    }

    public function calendarSyncs()
    {
        return $this->hasMany(CalendarSync::class);
    }

    public function shares()
    {
        return $this->hasMany(eventShareLog::class);
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now())->where('status', 'approved');
    }

    public function scopePast($query)
    {
        return $query->where('date', '<', now())->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}