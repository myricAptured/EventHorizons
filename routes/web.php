<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileImageController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\QRCodeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student-login', function () {
    return view('auth.student-login');
})->name('login');

Route::get('/organizer-login', function () {
    return view('auth.organizer-login');
})->name('organizer.login.form');

Route::get('/student-signup', function () {
    return view('auth.student-signup');
})->name('student.signup.form');

Route::get('/organizer-signup', function () {
    return view('auth.organizer-signup');
})->name('organizer.signup.form');

// Authentication routes
Route::post('/student-signup', [AuthController::class, 'studentSignup'])->name('student.signup');
Route::post('/organizer-signup', [AuthController::class, 'organizerSignup'])->name('organizer.signup');
Route::post('/student-login', [AuthController::class, 'studentLogin'])->name('student.login');
Route::post('/organizer-login', [AuthController::class, 'organizerLogin'])->name('organizer.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Student Dashboard routes (protected)
Route::middleware('auth:student')->group(function () {
    Route::get('/student-dashboard', function () {
        return view('dashboard.student');
    })->name('student.dashboard');
    
    // Profile routes
    Route::post('/upload-profile-image', [ProfileImageController::class, 'upload'])->name('profile.image.upload');
    Route::post('/update-profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // Event routes for students
    Route::prefix('student/api')->group(function () {
        Route::get('/events', [EventController::class, 'index']);
        Route::get('/events/today', [EventController::class, 'today']);
        Route::get('/events/my-registrations', [EventController::class, 'myRegistrations']);
        Route::post('/events/{eventId}/register', [EventController::class, 'register']);
        
        // Attendance routes
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn']);
        Route::get('/attendance/my-attendance', [AttendanceController::class, 'myAttendance']);
        Route::get('/attendance/stats', [AttendanceController::class, 'stats']);
        
        // Absence routes
        Route::post('/absences', [AttendanceController::class, 'requestAbsence']);
        Route::get('/absences', [AttendanceController::class, 'myAbsences']);
        
        // QR Code routes
        Route::get('/qr/generate', [QRCodeController::class, 'generateStudentQR']);
        Route::get('/qr/info', [QRCodeController::class, 'getStudentInfo']);
        
        // QR validation endpoint (accessible from student context)
        Route::post('/qr/validate', [QRCodeController::class, 'validateToken']);
    });
});

// Organizer Dashboard routes (protected)
Route::middleware('auth:organizer')->group(function () {
    Route::get('/organizer-dashboard', function () {
        return view('dashboard.organizer');
    })->name('organizer.dashboard');
    
    // Event management for organizers
    Route::prefix('organizer/api')->group(function () {
        // Event CRUD
        Route::get('/events', [EventController::class, 'index']);
        Route::get('/events/my-events', [EventController::class, 'myEvents']);
        Route::get('/events/{id}', [EventController::class, 'show']);
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);
        Route::get('/events/{id}/registrations', [EventController::class, 'getRegistrations']);
        
        // Statistics
        Route::get('/stats', [EventController::class, 'organizerStats']);
        
        // Attendance Management
        Route::post('/attendance/manual-check-in', [AttendanceController::class, 'manualCheckIn']);
        Route::post('/attendance/scan-qr', [AttendanceController::class, 'scanQRCheckIn']);
        Route::get('/attendance/event/{eventId}', [AttendanceController::class, 'getEventAttendance']);
        Route::delete('/attendance/event/{eventId}', [AttendanceController::class, 'clearEventAttendance']);
        
        // Absence Management
        Route::get('/absences/pending', [AttendanceController::class, 'getPendingAbsences']);
        Route::get('/absences/all', [AttendanceController::class, 'getAllAbsences']);
        Route::post('/absences/{id}/approve', [AttendanceController::class, 'approveAbsence']);
        Route::post('/absences/{id}/reject', [AttendanceController::class, 'rejectAbsence']);
        
        // QR validation endpoint (accessible to organizers)
        Route::post('/qr/validate', [QRCodeController::class, 'validateToken']);
    });
});

// Forum routes for students
Route::middleware('auth:student')->group(function () {
    Route::prefix('student')->group(function () {
        Route::get('/api/forum/posts', [ForumController::class, 'index']);
        Route::post('/api/forum/posts', [ForumController::class, 'store']);
        Route::post('/api/forum/posts/{postId}/reply', [ForumController::class, 'storeReply']);
    });
});

// Forum routes for organizers
Route::middleware('auth:organizer')->group(function () {
    Route::prefix('organizer')->group(function () {
        Route::get('/api/forum/posts', [ForumController::class, 'index']);
        Route::post('/api/forum/posts', [ForumController::class, 'store']);
        Route::post('/api/forum/posts/{postId}/reply', [ForumController::class, 'storeReply']);
        Route::post('/update-profile', [AuthController::class, 'updateOrganizerProfile']);
    });
});

// Temporary route for testing dashboard without login
Route::get('/test-dashboard', function () {
    return view('dashboard.student-test');
})->name('test.dashboard');
