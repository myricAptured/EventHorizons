<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $query = ForumPost::with(['user', 'replies.user'])->latest();
        
        // Filter by course if provided
        if ($request->has('course') && $request->course !== 'All Courses') {
            $query->where('poster_course', $request->course);
        }
        
        $posts = $query->get();
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'course' => 'nullable|string|max:255'
        ]);

        // Get authenticated student's name, profile image, and course
        $userName = 'Anonymous User';
        $userEmail = 'anonymous@example.com';
        $profileImage = null;
        $posterCourse = 'General';
        
        if (Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $userName = $student->name;
            $userEmail = $student->email;
            $profileImage = $student->profile_image;
            $posterCourse = $student->course;
        } elseif (Auth::guard('organizer')->check()) {
            $organizer = Auth::guard('organizer')->user();
            $userName = $organizer->name;
            $userEmail = $organizer->email;
            $posterCourse = 'Organizer';
        }

        // Create a user record if it doesn't exist for this student/organizer
        $user = \App\Models\User::firstOrCreate(
            ['email' => $userEmail],
            [
                'name' => $userName,
                'password' => bcrypt('password'), // temporary password
                'email_verified_at' => now(),
                'profile_image' => $profileImage
            ]
        );

        // Update user info if it has changed
        $updateData = [];
        if ($user->name !== $userName) {
            $updateData['name'] = $userName;
        }
        if ($user->profile_image !== $profileImage) {
            $updateData['profile_image'] = $profileImage;
        }
        
        if (!empty($updateData)) {
            $user->update($updateData);
        }

        $post = ForumPost::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'content' => $request->content,
            'course' => $request->course,
            'poster_course' => $posterCourse
        ]);

        $post->load('user');
        return response()->json($post);
    }

    public function storeReply(Request $request, $postId)
    {
        $request->validate([
            'content' => 'required|string'
        ]);

        // Get authenticated student's info
        $userName = 'Anonymous User';
        $userEmail = 'anonymous@example.com';
        $profileImage = null;
        
        if (Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $userName = $student->name;
            $userEmail = $student->email;
            $profileImage = $student->profile_image;
        } elseif (Auth::guard('organizer')->check()) {
            $organizer = Auth::guard('organizer')->user();
            $userName = $organizer->name;
            $userEmail = $organizer->email;
        }

        // Create a user record if it doesn't exist
        $user = \App\Models\User::firstOrCreate(
            ['email' => $userEmail],
            [
                'name' => $userName,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'profile_image' => $profileImage
            ]
        );

        // Update user info if it has changed
        $updateData = [];
        if ($user->name !== $userName) {
            $updateData['name'] = $userName;
        }
        if ($user->profile_image !== $profileImage) {
            $updateData['profile_image'] = $profileImage;
        }
        
        if (!empty($updateData)) {
            $user->update($updateData);
        }

        $reply = ForumReply::create([
            'forum_post_id' => $postId,
            'user_id' => $user->id,
            'content' => $request->content
        ]);

        $reply->load('user');
        return response()->json($reply);
    }
}
