<?php

namespace App\Http\Controllers\Api\UserAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users (Admin only).
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->is_admin) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Unauthorized. Only admins can view all users.',
            ], 403);
        }

        // Fetch all users
        $users = User::all();

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    } // End Function

    /**
     * Display the profile details of the logged-in user.
     * @return JsonResponse
     * @throws Exception
     */
    public function getUserProfile(): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function

    /**
     * Update the authenticated user's personal details.
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function updatePersonal(Request $request, $id): JsonResponse
    {
        try {
            $authUser = Auth::user();

            if (!$authUser) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.'
                ], 401);
            }

            // Find the target user
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'User not found.'
                ], 404);
            }

            // Check permissions — user can only update self unless admin
            if ($authUser->id !== $user->id && !$authUser->is_admin) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'You are not authorized to update this user.'
                ], 403);
            }
            // Validate input
            $request->validate([
                'first_name' => 'sometimes|required|string|max:255',
                'last_name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
                'phone_number' => 'sometimes|nullable|string|max:20',
            ]);

            // Update user details
            $user->update($request->only([
                'first_name',
                'last_name',
                'email',
                'phone_number',
            ]));

            // Refresh user instance
            $user->refresh();

            return response()->json([
                'status' => 'Success',
                'message' => 'User profile updated successfully.',
                'data' => $user
            ], 200);

        } catch (ValidationException $ex) {
            // Handle validation errors separately
            return response()->json([
                'status' => 'Validation Error',
                'message' => $ex->errors(),
            ], 422);
        } catch (Exception $exception) {
            return response()->json([
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function

    /**
     * Display details of a specific user.
     * @param mixed $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $authUser = Auth::user();

            if (!$authUser) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.',
                ], 401);
            }

            // Find the target user
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'User not found.',
                ], 404);
            }

            // Prevent non-admins from viewing others
            if ($authUser->id !== $user->id && !$authUser->is_admin) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'You are not authorized to view this user.',
                ], 403);
            }

            return response()->json([
                'status' => 'Success',
                'data' => $user,
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }// End Function

    /**
     * Delete a user (self or by Admin).
     * @param mixed $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {

            $authUser = Auth::user();

            if (!$authUser) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated user.',
                ], 401);
            }

            // Find the target user
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.',
                ], 404);
            }

            // Prevent non-admins from deleting others
            if ($authUser->id !== $user->id && !$authUser->is_admin) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You are not authorized to delete this user.',
                ], 403);
            }

            // Perform delete
            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'User deleted successfully.',
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }// End Function

    /**
     * Method to Destroy authentication session
     * @param mixed $id
     * @return JsonResponse
     */
    public function deactivate($id): JsonResponse
    {
        try {
            $authUser = Auth::user();

            if (!$authUser) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.'
                ], 401);
            }

            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'User not found.'
                ], 404);
            }

            // Check permissions
            if ($authUser->id !== $user->id && !$authUser->is_admin) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'You are not authorized to deactivate this user.'
                ], 403);
            }

            // Deactivate user
            $user->is_active = false;
            $user->save();

            // Revoke all access tokens
            $tokens = $user->tokens()->get();
            foreach ($tokens as $token) {
                $token->revoke();

                // Revoke related refresh tokens
                DB::table('oauth_refresh_tokens')
                    ->where('access_token_id', $token->id)
                    ->update(['revoked' => true]);
            }

            return response()->json([
                'status' => 'Success',
                'message' => 'User deactivated and all tokens revoked successfully.',
                'data' => $user
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function
}