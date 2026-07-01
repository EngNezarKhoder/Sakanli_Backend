<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('profile');

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'profile' => $user->profile,
        ]);
    }



    public function update(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|min:2|max:100',
            'phone' => 'required|string|min:6|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);
        $profile = $user->profile;
        if (!$profile) {
            return response()->json([
                'status' => 'error',
                'message' => 'Profile not found',
            ], 404);
        }
        if ($request->hasFile('image')) {
            if ($profile->image && Storage::disk('public')->exists($profile->image)) {
                Storage::disk('public')->delete($profile->image);
            }

            $path = $request->file('image')->store('profiles', 'public');

            $profile->update([
                'image' => $path,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث الحساب بنجاح',
        ]);
    }
}
