<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['organizer', 'registrations']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $events = $query->orderBy('event_date', 'asc')->get();
        
        if (Auth::guard('student')->check()) {
            $studentId = Auth::guard('student')->id();
            $events->each(function ($event) use ($studentId) {
                $event->is_registered = $event->hasStudent($studentId);
                $registration = $event->registrations()->where('student_id', $studentId)->first();
                $event->registration_status = $registration ? $registration->status : null;
                $event->qr_code = $registration ? $registration->qr_code : null;
            });
        }
        
        return response()->json(['success' => true, 'events' => $events]);
    }

    public function register(Request $request, $eventId)
    {
        $student = Auth::guard('student')->user();
        $event = Event::findOrFail($eventId);
        
        if ($event->hasStudent($student->id)) {
            return response()->json(['success' => false, 'message' => 'Already registered'], 400);
        }
        
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'status' => 'registered',
        ]);
        
        return response()->json(['success' => true, 'registration' => $registration]);
    }

    public function myRegistrations()
    {
        $student = Auth::guard('student')->user();
        $registrations = EventRegistration::with('event.organizer')
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json(['success' => true, 'registrations' => $registrations]);
    }

    public function today()
    {
        $student = Auth::guard('student')->user();
        $registrations = EventRegistration::with('event')
            ->where('student_id', $student->id)
            ->whereHas('event', function ($query) {
                $query->whereDate('event_date', now()->toDateString());
            })
            ->get();
        
        return response()->json(['success' => true, 'events' => $registrations]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'event_date' => 'required|date',
                'start_time' => 'required',
            ]);
            
            $organizer = Auth::guard('organizer')->user();
            
            if (!$organizer) {
                return response()->json([
                    'success' => false, 
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $event = Event::create(array_merge($request->all(), [
                'organizer_id' => $organizer->id,
                'qr_code' => 'EVT-' . strtoupper(Str::random(12)),
            ]));
            
            return response()->json(['success' => true, 'event' => $event]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to create event: ' . $e->getMessage()
            ], 500);
        }
    }

    // Organizer: Update event
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        $event->update($request->all());
        return response()->json(['success' => true, 'event' => $event]);
    }

    // Organizer: Delete event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        $event->delete();
        return response()->json(['success' => true, 'message' => 'Event deleted']);
    }

    // Organizer: Get single event details
    public function show($eventId)
    {
        $event = Event::withCount(['registrations', 'attendances'])->findOrFail($eventId);
        
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        return response()->json([
            'success' => true,
            'event' => $event,
        ]);
    }

    // Organizer: Get event registrations
    public function getRegistrations($eventId)
    {
        $event = Event::with(['registrations.student', 'registrations.attendance'])->findOrFail($eventId);
        
        if (Auth::guard('organizer')->check() && $event->organizer_id !== Auth::guard('organizer')->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        
        return response()->json([
            'success' => true,
            'event' => $event,
            'registrations' => $event->registrations,
            'stats' => [
                'total' => $event->registrations->count(),
                'attended' => $event->registrations->where('status', 'attended')->count(),
                'registered' => $event->registrations->where('status', 'registered')->count(),
                'missed' => $event->registrations->where('status', 'missed')->count(),
            ]
        ]);
    }

    // Organizer: Get my created events
    public function myEvents()
    {
        $organizer = Auth::guard('organizer')->user();
        $events = Event::where('organizer_id', $organizer->id)
            ->withCount(['registrations', 'attendances'])
            ->orderBy('event_date', 'desc')
            ->get();
        
        return response()->json(['success' => true, 'events' => $events]);
    }

    // Organizer: Get dashboard statistics
    public function organizerStats()
    {
        $organizer = Auth::guard('organizer')->user();
        
        $totalEvents = Event::where('organizer_id', $organizer->id)->count();
        $upcomingEvents = Event::where('organizer_id', $organizer->id)
            ->where('status', 'upcoming')
            ->where('event_date', '>=', now())
            ->count();
        $completedEvents = Event::where('organizer_id', $organizer->id)
            ->where('status', 'completed')
            ->count();
        
        $totalRegistrations = EventRegistration::whereHas('event', function ($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->count();
        
        $totalAttendances = \App\Models\EventAttendance::whereHas('event', function ($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->count();
        
        return response()->json([
            'success' => true,
            'stats' => [
                'total_events' => $totalEvents,
                'upcoming_events' => $upcomingEvents,
                'completed_events' => $completedEvents,
                'total_registrations' => $totalRegistrations,
                'total_attendances' => $totalAttendances,
                'attendance_rate' => $totalRegistrations > 0 ? round(($totalAttendances / $totalRegistrations) * 100, 2) : 0,
            ]
        ]);
    }
}
