<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\TasksLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Store a new task log entry.
 */
class TaksLogsController extends Controller
{
     public function store(Request $request)
    {
        try {
            $request->validate([
                'tasks_id' => 'required|integer|exists:tasks,id',
                'action' => 'required|string',
                'changed_from' => 'nullable|string',
                'changed_to' => 'nullable|string',
                'changed_from_json' => 'nullable|array',
                'changed_to_json' => 'nullable|array',
            ]);

            $log = TasksLogs::create([
                'users_id' => Auth::id(),
                'tasks_id' => $request->tasks_id,
                'action' => $request->action,
                'changed_from' => $request->changed_from,
                'changed_to' => $request->changed_to,
                'changed_from_json' => $request->changed_from_json,
                'changed_to_json' => $request->changed_to_json,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task log created successfully.',
                'data' => $log
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task log.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

     /**
      * Display logs for a specific task.
      * @param mixed $taskId
      * @return \Illuminate\Http\JsonResponse
      */
     public function index($taskId)
    {
        try {
            $logs = TasksLogs::where('tasks_id', $taskId)
                ->with('user:id,name,email')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Task logs retrieved successfully.',
                'data' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch task logs.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show a single log entry.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $log = TasksLogs::with('user:id,name,email')->find($id);

            if (!$log) {
                return response()->json([
                    'success' => false,
                    'message' => 'Log entry not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Log entry retrieved successfully.',
                'data' => $log
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve log entry.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete a log entry.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $log = TasksLogs::find($id);

            if (!$log) {
                return response()->json([
                    'success' => false,
                    'message' => 'Log entry not found.'
                ], 404);
            }

            $log->delete();

            return response()->json([
                'success' => true,
                'message' => 'Log entry deleted successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete log entry.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION
}
