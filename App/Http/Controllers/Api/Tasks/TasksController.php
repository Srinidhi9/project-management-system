<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Tasks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class TasksController extends Controller
{
    /**
     * Create a new task
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request, $projectId)
    {
        try {

            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Validate request
            $validated = $request->validate([
                'parent_id'      => 'nullable|exists:tasks,id',
                'title'          => 'required|string|max:255',
                'description'    => 'nullable|string',
                'priorities_id'  => 'nullable|exists:priorities,id',
                'labels_id'      => 'nullable|exists:labels,id',
                'lists_id'       => 'required|exists:lists,id',
                'tasks_status_id' => 'required|exists:tasks_status,id',
                'start_date'     => 'nullable|date',
                'end_date'       => 'nullable|date|after_or_equal:start_date',
            ]);

            // attach project + creator
            $validated['projects_id'] = $projectId;
            $validated['created_by']  = $user->id;


            // Auto display order
            $validated['display_order'] =
                (Tasks::where('lists_id', $request->lists_id)->max('display_order') ?? 0) + 1;

            // Create task
            $task = Tasks::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'data' => $task
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating task',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

     /**
      * List all tasks of a project.
      * @param Request $request
      * @return JsonResponse
      */
     public function index(Request $request)
    {
        try {

            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $query = Tasks::query();

            if ($request->project_id) {
                $query->where('projects_id', $request->project_id);
            }

            if ($request->status_id) {
                $query->where('task_status_id', $request->status_id);
            }

            if ($request->priority_id) {
                $query->where('priorities_id', $request->priority_id);
            }

            if ($request->search) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            $tasks = $query
                ->with(['priority', 'label', 'status', 'creator'])
                ->orderBy('display_order')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data' => $tasks
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching tasks',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Display details of specific task
     * @param mixed $id
     * @return JsonResponse
     */
    public function show($id)
    {
        try {

            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $task = Tasks::with(['priority', 'label', 'status', 'creator'])
                        ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $task
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching task',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * update a task
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $task = Tasks::findOrFail($id);

            $validated = $request->validate([
                'title'          => 'sometimes|string|max:255',
                'description'    => 'nullable|string',
                'priorities_id'  => 'nullable|exists:priorities,id',
                'labels_id'      => 'nullable|exists:labels,id',
                'lists_id'       => 'nullable|exists:lists,id',
                'task_status_id' => 'nullable|exists:tasks_status,id',
                'start_date'     => 'nullable|date',
                'end_date'       => 'nullable|date|after_or_equal:start_date',
            ]);

            // If moved to another list — recalc display order
            if ($request->lists_id && $request->lists_id != $task->lists_id) {
                $validated['display_order'] =
                    (Tasks::where('lists_id', $request->lists_id)->max('display_order') ?? 0) + 1;
            }

            $task->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Task updated successfully',
                'data' => $task
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating task',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Update only the status of a task
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function updateStatus(Request $request, $id)
{
    try {

        // Must be logged in
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Validate request
        $request->validate([
            'task_status_id' => 'required|integer|exists:tasks_status,id',
        ]);

        // Find task
        $task = Tasks::findOrFail($id);

        // Update status
        $task->task_status_id = $request->task_status_id;
        $task->save();

        return response()->json([
            "success" => true,
            "message" => "Task status updated successfully",
            "data" => $task
        ]);

    } catch (\Exception $e) {
        return response()->json([
            "success" => false,
            "message" => "Error updating task status",
            "error" => $e->getMessage()
        ], 500);
    }
}


    /**
     * Delete a task
     * @param mixed $id
     * @return JsonResponse
     */
    public function destroy($id)
    {
        try {
            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $task = Tasks::findOrFail($id);
            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting task',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Move a task to another list
     * @param Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function move(Request $request, $id)
    {
        try {
            // Must be logged in
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Validate request
            $validated = $request->validate([
                'lists_id' => 'required|exists:lists,id',
            ]);

            // Find task
            $task = Tasks::findOrFail($id);

            // If list changed, move and recalculate display order
            if ($task->lists_id != $validated['lists_id']) {
                $task->lists_id = $validated['lists_id'];

                // Put at end of new list
                $task->display_order =
                    (Tasks::where('lists_id', $validated['lists_id'])->max('display_order') ?? 0) + 1;

                $task->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Task moved successfully',
                'data'    => $task
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error moving task',
                'error'   => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION


}
