<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Organizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function studentSignup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => [
                'required',
                'string',
                'unique:students',
                'regex:/^202[1-9]-[0-9]{5}-SM-0$/'
            ],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|string|email:rfc|max:255|unique:students',
            'phone' => [
                'required',
                'string',
                'regex:/^09[0-9]{9}$/'
            ],
            'course' => 'required|string|in:BSA,BSCpE,BSENTREP,BSHM,BSIT,BSEDEN,BSEDMT',
            'year_level' => 'required|integer|in:1,2,3,4',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*]).*$/'
            ],
        ], [
            'student_id.regex' => 'Student ID must follow the format: 202X-XXXXX-SM-0 (where X is a valid year 2021-2029 and XXXXX is a 5-digit number)',
            'email.email' => 'Please enter a valid email address',
            'phone.regex' => 'Contact number must start with 09 and be exactly 11 digits (e.g., 09123456789)',
            'course.required' => 'Please select your course',
            'course.in' => 'Please select a valid course',
            'year_level.required' => 'Please select your year level',
            'year_level.in' => 'Please select a valid year level (1-4)',
            'password.regex' => 'Password must contain at least one lowercase letter, one uppercase letter, and one special character (!@#$%^&*)'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Combine the name fields (Last Name, First Name Middle Name)
        $nameParts = [$request->last_name . ',', $request->first_name];
        if (!empty($request->middle_name)) {
            $nameParts[] = $request->middle_name;
        }
        $fullName = implode(' ', $nameParts);

        $student = Student::create([
            'student_id' => $request->student_id,
            'name' => $fullName,
            'email' => $request->email,
            'phone' => $request->phone,
            'course' => $request->course,
            'year_level' => $request->year_level,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('student.login')->with('success', 'Registration successful! Please log in with your credentials.');
    }

    public function organizerSignup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|string|email:rfc|max:255|unique:organizers',
            'phone' => [
                'required',
                'string',
                'regex:/^09[0-9]{9}$/'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*]).*$/'
            ],
        ], [
            'email.email' => 'Please enter a valid email address',
            'phone.regex' => 'Contact number must start with 09 and be exactly 11 digits (e.g., 09123456789)',
            'password.regex' => 'Password must contain at least one lowercase letter, one uppercase letter, and one special character (!@#$%^&*)'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Combine the name fields (Last Name, First Name Middle Name)
        $nameParts = [$request->last_name . ',', $request->first_name];
        if (!empty($request->middle_name)) {
            $nameParts[] = $request->middle_name;
        }
        $fullName = implode(' ', $nameParts);

        $organizer = Organizer::create([
            'name' => $fullName,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('organizer.login')->with('success', 'Registration successful! Please log in with your credentials.');
    }

    public function studentLogin(Request $request)
    {
        $credentials = $request->validate([
            'student_id' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('student')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'student_id' => 'The provided credentials do not match our records.',
        ])->onlyInput('student_id');
    }

    public function organizerLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('organizer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('organizer.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'email' => 'required|email|max:255',
            'postal_address' => 'nullable|string|min:10|max:200',
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
        ], [
            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'postal_address.min' => 'Address must be at least 10 characters',
            'postal_address.max' => 'Address cannot exceed 200 characters',
            'phone.required' => 'Mobile number is required',
            'phone.regex' => 'Mobile number must start with 09 and be exactly 11 digits',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $student = Auth::guard('student')->user();
            
            // Check if email is being changed and if it's already taken by another student
            if ($request->email !== $student->email) {
                $emailExists = Student::where('email', $request->email)
                    ->where('id', '!=', $student->id)
                    ->exists();
                    
                if ($emailExists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This email is already in use by another student'
                    ], 422);
                }
            }
            
            $student->update([
                'organization' => $request->organization,
                'nickname' => $request->nickname,
                'date_of_birth' => $request->date_of_birth,
                'email' => $request->email,
                'postal_address' => $request->postal_address,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'data' => [
                    'organization' => $student->organization,
                    'nickname' => $student->nickname,
                    'date_of_birth' => $student->date_of_birth,
                    'email' => $student->email,
                    'postal_address' => $student->postal_address,
                    'phone' => $student->phone,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateOrganizerProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'email' => 'required|email|max:255',
            'office_address' => 'nullable|string|min:10|max:200',
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
        ], [
            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'office_address.min' => 'Office address must be at least 10 characters',
            'office_address.max' => 'Office address cannot exceed 200 characters',
            'phone.required' => 'Mobile number is required',
            'phone.regex' => 'Mobile number must start with 09 and be exactly 11 digits',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $organizer = Auth::guard('organizer')->user();
            
            // Check if email is being changed and if it's already taken by another organizer
            if ($request->email !== $organizer->email) {
                $emailExists = \App\Models\Organizer::where('email', $request->email)
                    ->where('id', '!=', $organizer->id)
                    ->exists();
                    
                if ($emailExists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This email is already in use by another organizer'
                    ], 422);
                }
            }
            
            $organizer->update([
                'organization' => $request->organization,
                'nickname' => $request->nickname,
                'date_of_birth' => $request->date_of_birth,
                'email' => $request->email,
                'office_address' => $request->office_address,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'data' => [
                    'organization' => $organizer->organization,
                    'nickname' => $organizer->nickname,
                    'date_of_birth' => $organizer->date_of_birth,
                    'email' => $organizer->email,
                    'office_address' => $organizer->office_address,
                    'phone' => $organizer->phone,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 500);
        }
    }
}
