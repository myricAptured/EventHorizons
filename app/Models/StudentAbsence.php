<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAbsence extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'absence_date',
        'reason',
        'status',
        'approved_by',
        'approved_at',
        'admin_notes',
    ];

    protected $casts = [
        'absence_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function approver()
    {
        return $this->belongsTo(Organizer::class, 'approved_by');
    }

    // Helper methods
    public function approve($organizerId, $notes = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $organizerId,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function reject($organizerId, $notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $organizerId,
            'approved_at' => now(),
            'admin_notes' => $notes,
        ]);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }
}
