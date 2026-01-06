<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileImageController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|in:profile,banner'
        ]);

        // Check which guard is authenticated
        $user = null;
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
        } elseif (Auth::guard('organizer')->check()) {
            $user = Auth::guard('organizer')->user();
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $type = $request->input('type');
        
        try {
            // Delete old image if exists
            if ($type === 'profile' && $user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            } elseif ($type === 'banner' && $user->banner_image) {
                Storage::disk('public')->delete($user->banner_image);
            }

            // Store new image
            $image = $request->file('image');
            $userType = Auth::guard('student')->check() ? 'student' : 'organizer';
            $filename = $userType . '_' . $type . '_' . $user->id . '_' . time() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('profile-images', $filename, 'public');

            // Update user record
            if ($type === 'profile') {
                $user->profile_image = $path;
            } else {
                $user->banner_image = $path;
            }
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'image_url' => Storage::url($path)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }
}
