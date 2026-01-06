<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EventRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'student_id',
        'status',
        'qr_code',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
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

    public function attendance()
    {
        return $this->hasOne(EventAttendance::class, 'registration_id');
    }

    // Generate unique QR code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($registration) {
            if (empty($registration->qr_code)) {
                $registration->qr_code = 'REG-' . strtoupper(Str::random(12));
            }
        });
    }

    // Helper methods
    public function markAsAttended()
    {
        $this->update(['status' => 'attended']);
    }

    public function markAsMissed()
    {
        $this->update(['status' => 'missed']);
    }

    public function isAttended()
    {
        return $this->status === 'attended';
    }
}
