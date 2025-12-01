<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\TasksComments;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TasksCommentsController extends Controller
{
    /**
     * Extract @mentions (no auth required)
     * @param mixed $text
     */
    private function extractMentions($text)
    {
        preg_match_all('/@([A-Za-z0-9_]+)/', $text, $matches);

        if (empty($matches[1])) {
            return [];
        }

        return User::whereIn('name', $matches[1])->pluck('id')->toArray();
    }

    /**
     * // List all comments (with threaded replies)
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($taskId)
    {
        try {
            $comments = TasksComments::where('task_id', $taskId)
                ->whereNull('parent_id')
                ->with('replies')
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $comments,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load comments.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     *  Add a comment or reply
     * @param \Illuminate\Http\Request $request
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $taskId)
    {
        try {
            $request->validate([
                'comment' => 'required|string',
                'parent_id' => 'nullable|exists:task_comments,id',
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.',
                ], 401);
            }

            $mentions = $this->extractMentions($request->comment);

            $comment = TasksComments::create([
                'task_id'   => $taskId,
                'user_id'   => $user->id,
                'parent_id' => $request->parent_id,
                'comment'   => $request->comment,
                'mentions'  => $mentions,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully.',
                'data' => $comment,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete comment
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $comment = TasksComments::find($id);

            if (!$comment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comment not found.',
                ], 404);
            }

            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete comment.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
