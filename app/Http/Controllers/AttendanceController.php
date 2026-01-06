<?php

namespace App\Http\Controllers;

use App\Models\EventAttendance;
use App\Models\EventRegistration;
use App\Models\StudentAbsence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);
        
        $student = Auth::guard('student')->user();
        $registration = EventRegistration::where('qr_code', $request->qr_code)
            ->where('student_id', $student->id)
            ->firstOrFail();
        
        // Check if already checked in
        $existingAttendance = EventAttendance::where('event_id', $registration->event_id)
            ->where('student_id', $student->id)
            ->first();
        
        if ($existingAttendance) {
            return response()->json(['success' => false, 'message' => 'Already checked in'], 400);
        }
        
        $attendance = EventAttendance::create([
            'event_id' => $registration->event_id,
            'student_id' => $student->id,
            'registration_id' => $registration->id,
            'check_in_method' => 'qr',
        ]);
        
        return response()->json(['success' => true, 'attendance' => $attendance]);
    }

    public function myAttendance()
    {
        $student = Auth::guard('student')->user();
        $attendance = EventAttendance::with('event')
            ->where('student_id', $student->id)
            ->orderBy('checked_in_at', 'desc')
            ->get();
        
        return response()->json(['success' => true, 'attendance' => $attendance]);
    }

    public function stats()
    {
        $student = Auth::guard('student')->user();
        
        $totalRegistrations = EventRegistration::where('student_id', $student->id)->count();
        $attended = EventRegistration::where('student_id', $student->id)
            ->where('status', 'attended')->count();
        $missed = EventRegistration::where('student_id', $student->id)
            ->where('status', 'missed')->count();
        
        return response()->json([
            'success' => true,
            'stats' => [
                'total_registrations' => $totalRegistrations,
                'attended' => $attended,
                'missed' => $missed,
                'attendance_rate' => $totalRegistrations > 0 ? round(($attended / $totalRegistrations) * 100, 2) : 0,
            ]
        ]);
    }

    public function requestAbsence(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);
        
        $student = Auth::guard('student')->user();
        
        // Create absence records for each date in the range
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        
        $absences = [];
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $absence = StudentAbsence::create([
                'student_id' => $student->id,
                'absence_date' => $date->toDateString(),
                'reason' => $request->reason,
            ]);
            $absences[] = $absence;
        }
        
        return response()->json([
            'success' => true, 
            'message' => 'Absence request submitted successfully',
            'absences' => $absences
        ]);
    }

    public function myAbsences()
    {
        $student = Auth::guard('student')->user();
        $absences = StudentAbsence::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json(['success' => true, 'absences' => $absences]);
    }

    // ==================== ORGANIZER METHODS ====================

    // Organizer: Manual check-in for a student
    public function manualCheckIn(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'student_id' => 'required|exists:students,id',
        ]);

        // Verify organizer owns the event
        $event = \App\Models\Event::findOrFail($request->event_id);
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Check if student is registered
        $registration = EventRegistration::where('event_id', $request->event_id)
            ->where('student_id', $request->student_id)
            ->first();

        if (!$registration) {
            return response()->json(['success' => false, 'message' => 'Student not registered for this event'], 400);
        }

        // Check if already checked in
        $existingAttendance = EventAttendance::where('event_id', $request->event_id)
            ->where('student_id', $request->student_id)
            ->first();

        if ($existingAttendance) {
            return response()->json(['success' => false, 'message' => 'Already checked in'], 400);
        }

        $attendance = EventAttendance::create([
            'event_id' => $request->event_id,
            'student_id' => $request->student_id,
            'registration_id' => $registration->id,
            'check_in_method' => 'manual',
        ]);

        // Load student relationship
        $attendance->load('student');

        return response()->json([
            'success' => true, 
            'attendance' => $attendance,
            'message' => 'Attendance marked successfully'
        ]);
    }

    // Organizer: Scan QR code to check in student
    public function scanQRCheckIn(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $registration = EventRegistration::where('qr_code', $request->qr_code)->firstOrFail();
        $event = $registration->event;

        // Verify organizer owns the event
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Check if already checked in
        $existingAttendance = EventAttendance::where('event_id', $event->id)
            ->where('student_id', $registration->student_id)
            ->first();

        if ($existingAttendance) {
            return response()->json(['success' => false, 'message' => 'Already checked in'], 400);
        }

        $attendance = EventAttendance::create([
            'event_id' => $event->id,
            'student_id' => $registration->student_id,
            'registration_id' => $registration->id,
            'check_in_method' => 'qr_scan',
        ]);

        return response()->json([
            'success' => true,
            'attendance' => $attendance,
            'student' => $registration->student,
            'event' => $event
        ]);
    }

    // Organizer: Get attendance report for an event
    public function getEventAttendance($eventId)
    {
        $event = \App\Models\Event::with(['attendances.student', 'registrations.student'])->findOrFail($eventId);

        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'event' => $event,
            'attendances' => $event->attendances,
            'total_registered' => $event->registrations->count(),
            'total_attended' => $event->attendances->count(),
            'attendance_rate' => $event->registrations->count() > 0 
                ? round(($event->attendances->count() / $event->registrations->count()) * 100, 2) 
                : 0
        ]);
    }

    // Organizer: Get all pending absence requests
    public function getPendingAbsences()
    {
        $absences = StudentAbsence::with('student')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['success' => true, 'absences' => $absences]);
    }

    // Organizer: Approve absence request
    public function approveAbsence(Request $request, $absenceId)
    {
        $absence = StudentAbsence::findOrFail($absenceId);
        $organizer = Auth::guard('organizer')->user();

        $absence->approve($organizer->id, $request->notes);

        return response()->json(['success' => true, 'absence' => $absence]);
    }

    // Organizer: Reject absence request
    public function rejectAbsence(Request $request, $absenceId)
    {
        $absence = StudentAbsence::findOrFail($absenceId);
        $organizer = Auth::guard('organizer')->user();

        $absence->reject($organizer->id, $request->notes);

        return response()->json(['success' => true, 'absence' => $absence]);
    }

    // Organizer: Get all absences (for reporting)
    public function getAllAbsences()
    {
        $absences = StudentAbsence::with(['student', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['success' => true, 'absences' => $absences]);
    }

    // Organizer: Clear all attendance for an event
    public function clearEventAttendance($eventId)
    {
        $event = \App\Models\Event::findOrFail($eventId);

        // Verify organizer owns the event
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Delete all attendance records for this event
        $deletedCount = EventAttendance::where('event_id', $eventId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Attendance records cleared successfully',
            'deleted_count' => $deletedCount
        ]);
    }
}
