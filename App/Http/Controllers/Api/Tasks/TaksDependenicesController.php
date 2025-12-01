<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\TasksDependencies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class TaksDependenicesController extends Controller
{
    /**
     * Add a dependency to a task
     * @param \Illuminate\Http\Request $request
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $taskId)
    {
        try {
            $request->validate([
                'depends_on_id' => 'required|integer|exists:tasks,id',
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 401);
            }

            // Prevent task = itself
            if ($taskId == $request->depends_on_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'A task cannot depend on itself.',
                ], 400);
            }

            // Prevent circular dependency (A→B and B→A)
            $reverseCheck = TasksDependencies::where([
                'task_id' => $request->depends_on_id,
                'depends_on_id' => $taskId
            ])->exists();

            if ($reverseCheck) {
                return response()->json([
                    'success' => false,
                    'message' => 'Circular dependency detected.',
                ], 400);
            }

            $dependency = TasksDependencies::create([
                'task_id' => $taskId,
                'depends_on_id' => $request->depends_on_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Dependency added successfully.',
                'data' => $dependency,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add dependency.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * List dependencies for a task
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($taskId)
    {
        try {
            $dependencies = TasksDependencies::where('task_id', $taskId)
                ->with('dependency')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $dependencies,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dependencies.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Remove a dependency
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $dependency = TasksDependencies::find($id);

            if (!$dependency) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dependency not found.',
                ], 404);
            }

            $dependency->delete();

            return response()->json([
                'success' => true,
                'message' => 'Dependency removed successfully.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove dependency.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
