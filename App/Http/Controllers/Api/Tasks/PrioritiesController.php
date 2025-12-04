<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\priorities;
use Illuminate\Http\Request;
use Exception;

class PrioritiesController extends Controller
{
    /**
     * Create priority
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'  => 'required|string|max:255',
                'color' => 'nullable|string|max:50',
                'display_order' => 'nullable|integer'
            ]);

            $priority = priorities::create([
                'name'          => $request->name,
                'color'         => $request->color,
                'display_order' => $request->display_order ?? 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Priority created successfully',
                'data' => $priority
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create priority',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * List all priorities
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $priorities = priorities::orderBy('display_order')->get();

            return response()->json([
                'success' => true,
                'data' => $priorities
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch priorities',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show a single priority
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $priority = priorities::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $priority
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Priority not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }//END FUNCTION

    /**
     *  Update priority
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $priority = priorities::findOrFail($id);

            $request->validate([
                'name'  => 'sometimes|required|string|max:255',
                'color' => 'nullable|string|max:50',
                'display_order' => 'nullable|integer'
            ]);

            $priority->update([
                'name'          => $request->name ?? $priority->name,
                'color'         => $request->color ?? $priority->color,
                'display_order' => $request->display_order ?? $priority->display_order,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Priority updated successfully',
                'data' => $priority
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update priority',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete priority
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $priority = priorities::findOrFail($id);
            $priority->delete();

            return response()->json([
                'success' => true,
                'message' => 'Priority deleted successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete priority',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

}
