<?php

namespace App\Http\Controllers\Api\UserAuth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Exception;

class AdminRegisterController extends Controller
{
    /**
 * Register a new user (Admin only).
 */
public function register(Request $request)
{
    try {
        $user = Auth::user();

        // Check if the authenticated user is an admin
        if (!$user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only admins can register users.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone_number' => 'nullable|string|size:10',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'is_admin' => 'required|boolean',
        // 'is_active' => 'required|boolean',
        'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $userData = [
        'id' => $request->id,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone_number' => $request->phone_number,
        'password' => Hash::make($request->password),
        'is_admin' => $request->is_admin,
        'is_active' => $request->is_active,
    ];

    // Handle profile photo upload
    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        $userData['profile_photo'] = $path;
    }

    $user = User::create($userData);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully!',
            'user' => $user
        ], 201);

    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
}
