<?php

namespace App\Http\Controllers\Api\Projects;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Lists;
use Illuminate\Support\Facades\Auth;


class ListsController extends Controller
{
    /**
     * Display a listing of lists.
     * @return void
     */
    public function index($projectId)
    {
        try{

            // Fetch all lists for the given project ordered by display_order
            $lists = Lists::where('projects_id', $projectId)
             ->orderBy('display_order')
             ->get();

        return response()->json([
            'success' => true,
            'data' => $lists,
        ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching roles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * store a newly created list in storage.
     * @param Request $request
     * @return void
     */
    public function store(Request $request, $projectId)
    {
        try{
            $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please log in.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'display_order' => 'nullable|integer',
        ]);

        $validated['display_order'] =
                $validated['display_order'] ??
                ((Lists::where('projects_id', $projectId)->max('display_order')?? 0) + 1);

        $validated['projects_id'] = $projectId;

        $list = Lists::create($validated);

        return response()->json([
            'success' => true,
            'data' => $list,
        ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the list.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show a specific list
     * @param mixed $projectId
     * @param mixed $listId
     * @return JsonResponse
     */
    public function show($projectId, $listId)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $list = Lists::where('projects_id', $projectId)->findOrFail($listId);

            return response()->json([
                'success' => true,
                'data' => $list
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching list',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION


    /**
     * Update a list
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function update(Request $request, $listId, $projectId)
    {
        try{

            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only admins can update lists.'
                ], 403);
            }

            // Find the list
            $list = Lists::where('projects_id', $projectId)->findOrFail($listId);

            if (!$list) {
                return response()->json([
                    'success' => false,
                    'message' => 'List not found.'
                ], 404);
            }

            // Validate input
            $data = $request->validate([
                'name' => 'sometimes|required|string',
                'display_order' => 'sometimes|nullable|integer',
            ]);

            // Update the list
            $list->update($data);

            return response()->json([
                'success' => true,
                'data' => $list,
            ], 200);
        }catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the list.',
                'error' => $e->getMessage(),
            ], 500);    
        }
    }//END FUNCTION

    /**
     * Delete a list
     * @param mixed $id
     * @return JsonResponse
     */
    public function destroy($listId, $projectId)
    {
        try{
            $user = Auth::user();

            if (!$user || !$user->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only admins can delete lists.'
                ], 403);
            }

            // Find the list
            $list = Lists::where('projects_id', $projectId)->findOrFail($listId);

            if (!$list) {
                return response()->json([
                    'success' => false,
                    'message' => 'List not found.'
                ], 404);
            }

            // Delete the list
            $list->delete();

            return response()->json([
                'success' => true,
                'message' => 'List deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the list.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }//END FUNCTION
}
