<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\labels;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;

class LabelsController extends Controller
{
    /**
     *  Create new label
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'  => 'required|string|max:255',
                'color' => 'nullable|string|max:50',
            ]);

            $label = labels::create([
                'name'  => $request->name,
                'color' => $request->color,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Label created successfully',
                'data' => $label
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create label',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Get all labels
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $labels = labels::orderBy('name')->get();

            return response()->json([
                'success' => true,
                'data' => $labels
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch labels',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show single label
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $label = labels::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $label
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Label not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }//END FUNCTION

    /**
     * Update label
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $label = labels::findOrFail($id);

            $request->validate([
                'name'  => 'sometimes|required|string|max:255',
                'color' => 'nullable|string|max:50',
            ]);

            $label->update([
                'name'  => $request->name ?? $label->name,
                'color' => $request->color ?? $label->color,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Label updated successfully',
                'data' => $label
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update label',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Delete label
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $label = labels::findOrFail($id);
            $label->delete();

            return response()->json([
                'success' => true,
                'message' => 'Label deleted successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete label',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

}
