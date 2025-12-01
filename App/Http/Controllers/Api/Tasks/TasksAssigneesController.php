<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class TasksAssigneesController extends Controller
{
     /**
      * Assign a user to a task
      * @param \Illuminate\Http\Request $request
      * @return \Illuminate\Http\JsonResponse
      */
     public function assign(Request $request)
    {
        try {

            // Auth check
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Validate
            $validated = $request->validate([
                'tasks_id'    => 'required|exists:tasks,id',
                'assigned_to' => 'required|exists:users,id'
            ]);

            $taskId = $validated['tasks_id'];
            $assignedTo = $validated['assigned_to'];

            // Check if already assigned
            $exists = DB::table('tasks_assignees')
                ->where('tasks_id', $taskId)
                ->where('assigned_to', $assignedTo)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'User already assigned to this task'
                ], 409); 
            }

            // Insert assignment
            DB::table('task_assignees')->insert([
                'task_id'    => $taskId,
                'assigned_to' => $assignedTo,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User assigned successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error assigning user',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION


    /**
     * Unassign a user from a task
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function unassign(Request $request)
    {
        try {

            // Auth check
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Validate
            $validated = $request->validate([
                'task_id'    => 'required|exists:tasks,id',
                'assigned_to' => 'required|exists:users,id'
            ]);

            $deleted = DB::table('task_assignees')
                ->where('task_id', $validated['task_id'])
                ->where('assigned_to', $validated['assigned_to'])
                ->delete();

            if ($deleted === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'User is not assigned to this task'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'User unassigned successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error unassigning user',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION
}
