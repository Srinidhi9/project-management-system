<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Tasks;
use App\Models\TasksAttachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Exception;

class TasksAttachmentsController extends Controller
{
    /**
     * Upload attachment for a task
     * @param \Illuminate\Http\Request $request
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $taskId)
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

            $task = Tasks::findOrFail($taskId);

            $request->validate([
                'file' => 'required|file|max:10240' // 10MB
            ]);

            $file = $request->file('file');

            $path = $file->store('task_attachments', 'public');

            $attachment = TasksAttachments::create([
                'task_id' => $task->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Attachment uploaded successfully',
                'data' => $attachment
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading attachment',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * List attachments for a task
     * @param mixed $taskId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index($taskId)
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

            $task = Tasks::findOrFail($taskId);

            $attachments = TasksAttachments::where('task_id', $task->id)->get();

            return response()->json([
                'success' => true,
                'data' => $attachments
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching attachments',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

        /**
         * Delete a task attachment
         * @param mixed $taskId
         * @param mixed $attachmentId
         * @return \Illuminate\Http\JsonResponse
         */
        public function destroy($taskId, $attachmentId)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $task = Tasks::findOrFail($taskId);

            $attachment = TasksAttachments::where('task_id', $task->id)
                ->where('id', $attachmentId)
                ->firstOrFail();

            // Delete physical file
            if (Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            $attachment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting attachment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
