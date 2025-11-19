<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use App\Models\ProjectsMembers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProjectsController extends Controller
{
    /**
     *  List all projects (Admin can see all, users only their own)
     * @return void
     */
    public function index()
    {
        try {

            $user = Auth::user();

            // Check if user is admin
            if ($user->is_admin) {
                $projects = Projects::with([
                       'creator:id,first_name,last_name', 
                       'roles.role', 
                       'members.user:id,first_name,last_name,email'
                    ])
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                // Regular user: fetch only their projects
                $projects = Projects::where('created_by', $user->id)
                    ->orWhereRelation('members', 'user_id', $user->id)
                    ->with([
                        'creator:id,first_name,last_name',
                        'roles.role:id,name',
                        'members.user:id,first_name,last_name,email',
                    ])
                    ->orderBy('created_at', 'desc')
                    ->get();
            }
            return response()->json([
                'success' => true,
                'data' => $projects,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Create a new project
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function store(Request $request)
    {

        try {
            $user = Auth::user();

            // Only system admin can create projects.
            if (!$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please log in.'
                ], 403);
            }

            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                // 'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $data['created_by'] = $user->id;
            $data['start_date'] = now();

            $project = Projects::create($data);

            return response()->json([
                'success' => true,
                'data' => $project
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the project.',
                'error' => $e->getMessage(),
            ], 500);
        }

    }//END FUNCTION

    /**
     * Display details of specific project
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {

            $user = Auth::user();

            // ADMIN CAN SEE ANY PROJECT 
            if ($user->is_admin) {
                $project = Projects::with([
                    'creator:id,first_name,last_name',
                    'roles.role:id,name',
                    'members.user:id,first_name,last_name,email'
                ])->findOrFail($id);

                return response()->json(['success' => true, 'data' => $project], 200);
            }

            // REGULAR USER: CHECK ACCESS 
            $project = Projects::where('id', $id)
                ->where(function ($query) use ($user) {
                    $query->where('created_by', $user->id)    // user created the project
                        ->orWhereHas('members', function ($q) use ($user) {
                            $q->where('user_id', $user->id); // or is a project member
                        });
                })
                ->with([
                    'creator:id,first_name,last_name',
                    'roles.role:id,name',
                    'members.user:id,name,email'
                ])
                ->first();

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to view this project.'
                ], 403);
            }
            return response()->json([
                'success' => true,
                'data' => $project,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Update project
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();

            // Fetch the project
            $project = Projects::find($id);

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found.'
                ], 404);
            }

            // Only admin or project creator can update
            $isProjectAdmin = $this->isProjectAdmin($project->id, $user->id);

            if (!$user->is_admin && !$isProjectAdmin && $project->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only system admin, project admin or creator can update this project.'
                ], 403);
            }

            // Validate input
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|nullable|string',
                'start_date' => 'sometimes|nullable|date',
                'end_date' => 'sometimes|nullable|date|after_or_equal:start_date',
            ]);

            // Check for validation errors
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Update project fields
            $project->update($request->only([
                'name',
                'description',
                'start_date',
                'end_date',
            ]));

            return response()->json([
                'success' => true,
                'data' => $project,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete a project
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {

            $user = Auth::user();

            // Fetch the project
            $project = Projects::find($id);

            if (!$project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found.'
                ], 404);
            }

            // Check if user has access
            $isProjectAdmin = $this->isProjectAdmin($project->id, $user->id);

            if (!$user->is_admin && !$isProjectAdmin && $project->created_by !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only system admin, project admin or creator can delete this project.'
                ], 403);
            }

            // Delete the project
            $project->delete();

            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the project.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * //Helper Methods
     * @param mixed $projectId
     * @param mixed $userId
     */
    private function isProjectAdmin($projectId, $userId)
    {
        return ProjectsMembers::where('project_id', $projectId)
            ->where('users_id', $userId)
            ->whereHas('projectRole.role', function ($query) {
                $query->where('name', 'admin');
            })
            ->exists();
    }//END FUNCTION

}
