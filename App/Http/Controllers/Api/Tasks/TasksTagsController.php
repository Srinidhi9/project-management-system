<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Tasks;
use Illuminate\Http\Request;

class TasksTagsController extends Controller
{
    /**
     * Assign tags to a task (multiple allowed)
     * @param \Illuminate\Http\Request $request
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $taskId)
    {
        try {
            $request->validate([
                'tags' => 'required|array',
                'tags.*' => 'exists:tags,id'
            ]);

            $task = Tasks::findOrFail($taskId);

            // attach all tags
            $task->tags()->attach($request->tags);

            return response()->json([
                'success' => true,
                'message' => 'Tags assigned successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to assign tags',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * list of tags
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($taskId)
    {
        try {
            $task = Tasks::with('tags')->findOrFail($taskId);

            return response()->json([
                'success' => true,
                'data' => $task->tags
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch task tags',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Remove a specific tag from a task
     * @param mixed $taskId
     * @param mixed $tagId
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($taskId, $tagId)
    {
        try {
            $task = Tasks::findOrFail($taskId);

            // detach specific tag
            $task->tags()->detach($tagId);

            return response()->json([
                'success' => true,
                'message' => 'Tag removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to remove tag',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Sync tags (replace all old tags with new)
     * @param \Illuminate\Http\Request $request
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function sync(Request $request, $taskId)
    {
        try {
            $request->validate([
                'tags' => 'required|array',
                'tags.*' => 'exists:tags,id'
            ]);

            $task = Tasks::findOrFail($taskId);

            // sync tags
            $task->tags()->sync($request->tags);

            return response()->json([
                'success' => true,
                'message' => 'Tags synced successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to sync tags',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
