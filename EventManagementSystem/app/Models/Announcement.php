<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'created_by',
        'target_audience',
    ];

    public function creator()
    {
        return $this->belongsTo(Register::class, 'created_by');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\Register::class, 'id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'announcement_id');
    }

    
}
