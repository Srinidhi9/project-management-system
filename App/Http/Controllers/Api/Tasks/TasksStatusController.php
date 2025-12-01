<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\TasksStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Store a newly created task status.
 */
class TasksStatusController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'  => 'required|string|max:255',
                'color' => 'nullable|string|max:50'
            ]);

            $status = TasksStatus::create([
                'name'  => $request->name,
                'color' => $request->color
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task status created successfully.',
                'data' => $status
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating task status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Display a listing of task statuses.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $statuses = TasksStatus::select('id', 'name', 'color', 'created_at')->get();

            return response()->json([
                'success' => true,
                'message' => 'Task statuses fetched successfully.',
                'data' => $statuses
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching task statuses.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show a specific task status.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $status = TasksStatus::find($id);

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task status not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Task status fetched successfully.',
                'data' => $status
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching task status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     *  Update a task status.
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name'  => 'required|string|max:255',
                'color' => 'nullable|string|max:50'
            ]);

            $status = TasksStatus::find($id);

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task status not found.'
                ], 404);
            }

            $status->update([
                'name'  => $request->name,
                'color' => $request->color
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Task status updated successfully.',
                'data' => $status
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating task status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Remove a task status.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $status = TasksStatus::find($id);

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Task status not found.'
                ], 404);
            }

            $status->delete();

            return response()->json([
                'success' => true,
                'message' => 'Task status deleted successfully.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting task status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }// END FUNCTION
}
