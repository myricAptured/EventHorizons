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
        'location',
        'course',
        'event_date',
        'start_time',
        'end_time',
        'max_participants',
        'status',
        'organizer_id',
        'qr_code',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    // Relationships
    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function attendances()
    {
        return $this->hasMany(EventAttendance::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'event_registrations')
                    ->withPivot('status', 'qr_code', 'registered_at')
                    ->withTimestamps();
    }

    // Helper methods
    public function isUpcoming()
    {
        return $this->status === 'upcoming' && $this->event_date->isFuture();
    }

    public function isOngoing()
    {
        return $this->status === 'ongoing';
    }

    public function isCompleted()
    {
        return $this->status === 'completed' || $this->event_date->isPast();
    }

    public function getAttendanceCount()
    {
        return $this->attendances()->count();
    }

    public function getRegistrationCount()
    {
        return $this->registrations()->count();
    }

    public function hasStudent($studentId)
    {
        return $this->registrations()->where('student_id', $studentId)->exists();
    }
}
