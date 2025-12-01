<?php

namespace App\Http\Controllers\Api\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Tags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class TagsController extends Controller
{

    /**
     *  Store a new tag.
     * Validations:
     *  - name: required, string, unique (case-insensitive)
     *  - color: nullable|string
     *  - display_order: optional int (if not provided we calculate)
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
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

            $validated = $request->validate([
                'name' => 'required|string|max:191|unique:tags,name',
                'color' => 'nullable|string|max:50',
                'display_order' => 'nullable|integer'
            ]);

            if (!isset($validated['display_order'])) {
                $validated['display_order'] = (Tags::max('display_order') ?? 0) + 1;
            } else {
                // If display_order is provided, shift existing tags down (make room).
                DB::transaction(function () use ($validated) {
                    Tags::where('display_order', '>=', $validated['display_order'])
                        ->increment('display_order');
                });
            }

            $tag = Tags::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tag created successfully',
                'data' => $tag
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating tag',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /*
     * Index - return paginated tags by default.
     * If query param `all=1` is present -> return all tags (no pagination).
     *
     * Query params:
     *  - all=1           -> return all tags (no pagination)
     *  - per_page=<int>  -> pagination size (default 15)
     *  - q=<string>      -> search by name (partial)
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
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

            $query = Tags::query();

            if ($request->has('q')) {
                $q = $request->get('q');
                $query->where('name', 'like', "%{$q}%");
            }

            $query->orderBy('display_order', 'asc');

            if ($request->filled('all') && (int)$request->get('all') === 1) {
                // Return full list (no pagination)
                $tags = $query->get();
                return response()->json([
                    'success' => true,
                    'data' => $tags
                ]);
            }

            // Paginated response
            $perPage = (int) $request->get('per_page', 15);
            $tags = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $tags
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching tags',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Show a single tag.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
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

            $tag = Tags::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $tag
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching tag',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Update a tag.
     * Validations:
     *  - name: sometimes|required|string|unique:tags,name,{id}
     *  - color: nullable|string
     *  - display_order: nullable|integer (handles reordering)
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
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

            $tag = Tags::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:191|unique:tags,name,' . $tag->id,
                'color' => 'nullable|string|max:50',
                'display_order' => 'nullable|integer'
            ]);

            // Handle display_order change (reorder)
            if (array_key_exists('display_order', $validated)) {
                $newOrder = (int)$validated['display_order'];
                $oldOrder = (int)$tag->display_order;

                if ($newOrder !== $oldOrder) {
                    DB::transaction(function () use ($newOrder, $oldOrder, $tag) {
                        if ($newOrder < $oldOrder) {
                            // Shift down tags in [newOrder, oldOrder-1] up by 1
                            Tags::where('display_order', '>=', $newOrder)
                                ->where('display_order', '<', $oldOrder)
                                ->increment('display_order');
                        } else {
                            // Shift up tags in (oldOrder, newOrder] down by 1
                            Tags::where('display_order', '>', $oldOrder)
                                ->where('display_order', '<=', $newOrder)
                                ->decrement('display_order');
                        }

                        // Finally update this tag's order (done after shifting)
                        $tag->display_order = $newOrder;
                        $tag->save();
                    });

                    // Remove display_order from $validated so we don't double-save below
                    unset($validated['display_order']);
                }
            }

            // Update remaining fields
            if (!empty($validated)) {
                $tag->update($validated);
            }

            return response()->json([
                'success' => true,
                'message' => 'Tag updated successfully',
                'data' => $tag->fresh()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating tag',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION

    /**
     * Destroy a tag.
     * - Removes the tag and shifts display_order of remaining tags to close the gap.
     * - Consider whether you want to prevent deletion if the tag is used by tasks; currently it will delete and detach pivot.
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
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

            $tag = Tags::findOrFail($id);

            DB::transaction(function () use ($tag) {
                // Detach from tasks pivot table (if using Eloquent relationships, this will happen with cascade or manually)
                if (method_exists($tag, 'tasks')) {
                    $tag->tasks()->detach();
                } else {
                    // fallback to raw pivot delete (table name per your schema)
                    DB::table('tasks_tags')->where('tags_id', $tag->id)->delete();
                }

                $oldOrder = (int)$tag->display_order;
                $tag->delete();

                // shift remaining tags up to fill the gap
                Tags::where('display_order', '>', $oldOrder)->decrement('display_order');
            });

            return response()->json([
                'success' => true,
                'message' => 'Tag deleted successfully'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting tag',
                'error' => $e->getMessage()
            ], 500);
        }
    }//END FUNCTION
}
