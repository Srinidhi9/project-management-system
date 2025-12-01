<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use App\Models\ProjectsMembers;
use App\Models\ProjectsRoles;
use Auth;
use Illuminate\Http\Request;

class ProjectsMembersController extends Controller
{
    /**
     * Add a user as a member to a project.
     * @param \Illuminate\Http\Request $request
     * @param mixed $projectId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $projectId)
    {
        try {

            $user = Auth::user();
            $project = Projects::findOrFail($projectId);

            // Only system admin OR project creator can add members
            if (!$user->is_admin && $user->id !== $project->created_by) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please log in.'
                ], 403);
            }

            // Validate input
            $validated = $request->validate([
                'users_id' => 'required|exists:users,id',
                'projects_roles_id' => 'required|exists:projects_roles,id',
            ]);

            // Add required fields
            $validated['projects_id'] = $projectId;
            $validated['added_by'] = $user->id;
            $validated['joined_at'] = now();

            // Prevent duplicates
            $exists = ProjectsMembers::where('projects_id', $projectId)
                ->where('users_id', $validated['users_id'])
                ->first();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'User is already a member of this project.'
                ], 422);
            }


            $projectMember = ProjectsMembers::create($validated);

            return response()->json([
                'success' => true,
                'data' => $projectMember,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding project member.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * List all members of a project.
     * @param mixed $projectId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($projectId)
    {
        try {
            // Fetch project members
            $projectMembers = ProjectsMembers::where('projects_id', $projectId)
                ->with('user:id,first_name,last_name,email', 'projectsRoles.role:id,name')
                ->get();


            return response()->json([
                'success' => true,
                'data' => $projectMembers,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching project members.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    public function update(Request $request, $memberId, $projectId)
    {

        try {

            $user = Auth::user();
            $project = Projects::findOrFail($projectId);
            $member = ProjectsMembers::where('projects_id', $projectId)->findOrFail($memberId);


            if (!$user->is_admin && $user->id !== Projects::find($projectId)->created_by) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please log in.'
                ], 403);
            }

            $request->validate([
                'projects_roles_id' => 'required|exists:projects_roles,id',
            ]);
            $member->update([
                'projects_roles_id' => $request->projects_roles_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Member role updated successfully.',
                'data' => $member
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching project members.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove a member from a project.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($projectId, $memberId)
    {
        try {

            $user = Auth::user();
            $project = Projects::findOrFail($projectId);
            $member = ProjectsMembers::where('projects_id', $projectId)->findOrFail($memberId);


            if (!$user->is_admin && $user->id !== $project->created_by) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please log in.'
                ], 403);
            }

            if (!$member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project member not found.',
                ], 404);
            }

            // Delete the project member
            $member->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project member removed successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing project member.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
