<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventAttendance extends Model
{
    use HasFactory;

    protected $table = 'event_attendance';

    protected $fillable = [
        'event_id',
        'student_id',
        'registration_id',
        'checked_in_at',
        'check_in_method',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function registration()
    {
        return $this->belongsTo(EventRegistration::class, 'registration_id');
    }

    // Mark registration as attended when attendance is created
    protected static function boot()
    {
        parent::boot();

        static::created(function ($attendance) {
            if ($attendance->registration) {
                $attendance->registration->markAsAttended();
            }
        });
    }
}
