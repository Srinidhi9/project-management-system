<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class RolesController extends Controller
{
    /**
     * Display a listing of roles.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        try{
            $roles = Roles::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $roles,
        ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching roles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Store a newly created role in storage.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try{
            $user = Auth::user();

            // Check admin access
            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only admins can create roles.'
                ], 403);
            }

            // Validate input
            $data = $request->validate([
                'name' => 'required|string|unique:roles,name',
            ]);

            // Check for existing role
            if (Roles::where('name', $data['name'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role with this name already exists.',
                ], 409);
            }

            // Create new role
            $role = Roles::create($data);

            return response()->json([
                'success' => true,
                'data' => $role,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the role.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Update the specified role in storage.
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        try{

            $user = Auth::user();
            if (!$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only admins can update roles.'
                ], 403);
            }

            // Validate input
            $data = $request->validate([
                'name' => 'required|string|unique:roles,name,' . $id,
            ]);

            $role = Roles::find($id);

            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found.',
                ], 404);
            }
            
            // Check for existing role name conflict
            if ($role->name !== $data['name'] && Roles::where('name', $data['name'])->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role with this name already exists.',
                ], 409);
            }

            // Update role
            $role->update($data);

            return response()->json([
                'success' => true,
                'data' => $role,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the role.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Remove the specified role from storage.
     * @param mixed $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try{
            $user = Auth::user();

            // Check admin access
            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only admins can delete roles.'
                ], 403);
            }

            // Find role by ID
            $role = Roles::find($id);

            if (!$role) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role not found.',
                ], 404);
            }

            // Delete role
            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Role deleted successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the role.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
