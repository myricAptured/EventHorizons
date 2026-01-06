<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeController extends Controller
{
    public function generateStudentQR()
    {
        $student = Auth::guard('student')->user();
        
        if (!$student) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        // Generate or retrieve existing token
        if (!$student->qr_token || ($student->qr_expires_at && now()->greaterThan($student->qr_expires_at))) {
            // Generate new unique token
            $student->qr_token = Str::random(32);
            $student->qr_expires_at = now()->addDays(30); // Token valid for 30 days
            $student->save();
        }
        
        // QR content: ATT|<unique_token>
        $qrContent = 'ATT|' . $student->qr_token;
        
        // Generate QR code as SVG (no PHP extensions required)
        $qr = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrContent);
        
        return response($qr)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
    
    public function getStudentInfo()
    {
        $student = Auth::guard('student')->user();
        
        if (!$student) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        return response()->json([
            'name' => $student->name,
            'student_id' => $student->student_id,
            'course' => $student->course,
            'year_level' => $student->year_level,
            'qr_token' => $student->qr_token,
            'qr_expires_at' => $student->qr_expires_at,
        ]);
    }
    
    public function validateToken(Request $request)
    {
        $token = $request->input('token');
        
        if (!$token) {
            return response()->json(['error' => 'Token is required'], 400);
        }
        
        // Find student with this token
        $student = \App\Models\Student::where('qr_token', $token)->first();
        
        if (!$student) {
            return response()->json(['error' => 'Invalid token'], 404);
        }
        
        // Check if token is expired
        if ($student->qr_expires_at && now()->greaterThan($student->qr_expires_at)) {
            return response()->json(['error' => 'Token has expired'], 403);
        }
        
        // Return student details
        return response()->json([
            'success' => true,
            'student' => [
                'id' => $student->id, // Add database ID for attendance marking
                'name' => $student->name,
                'student_id' => $student->student_id,
                'course' => $student->course,
                'year_level' => $student->year_level,
                'email' => $student->email,
            ]
        ]);
    }
}
