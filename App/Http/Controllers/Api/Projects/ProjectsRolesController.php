<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Controllers\Controller;
use Auth;
use App\Models\Projects;
use App\Models\ProjectsRoles;
use Illuminate\Http\Request;

class ProjectsRolesController extends Controller
{
    /**
     * get all roles for a project
     * @param mixed $projectId
     * @return void
     */
    public function index($projectId)
    {
        try {

            $roles = ProjectsRoles::where('project_id', $projectId)
                ->with('role:id,name')
                ->get();

            return response()->json([
                'success' => true,
                'roles' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching project members.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Add a new role to a project
     * @param \Illuminate\Http\Request $request
     * @param mixed $projectId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $projectId)
    {
        try {

            $user = Auth::user();

            
            $project = Projects::findOrFail($projectId);

            // Check if user has access
            if (!$user->is_admin && $project->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You do not have access to delete this project.'
                ], 403);
            }

            $validated = $request->validate([
                'role_id' => 'required|exists:roles,id'
            ]);

            // Prevent duplicate project_role entries for same role
            $exists = ProjectsRoles::where('projects_id', $project->id)
                                 ->where('roles_id', $validated['roles_id'])
                                 ->first();
            if ($exists) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Role already exists for this project.'
                ], 422);
            }

            // Create project-specific role
            $projectRole = ProjectsRoles::create([
                'projects_id' => $project->id,
                'roles_id' => $validated['role_id']
            ]);

            return response()->json([
                'success' => true,
                'data' => $projectRole
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete a project role
     * @param mixed $id
     * @return void
     */
    public function destroy($projectId, $id)
    {

        try {

            $user = Auth::user();

            $project = Projects::findOrFail($projectId);
            $projectRole = ProjectsRoles::where('project_id', $projectId)->findOrFail($id);
            

            // Check if user has access
            if (!$user->is_admin && $projectRole->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You do not have access to delete this project.'
                ], 403);
            }

            $projectRole->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Project role deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    } //END FUNCTION
}
