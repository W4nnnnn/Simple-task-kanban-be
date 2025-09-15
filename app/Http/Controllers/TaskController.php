<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Task::query();

            // Filter berdasarkan status
            if ($request->has('status') && $request->status) {
                $query->byStatus($request->status);
            }

            // Filter berdasarkan assignee
            if ($request->has('assignee') && $request->assignee) {
                $query->byAssignee($request->assignee);
            }

            // Filter tugas overdue
            if ($request->has('overdue') && $request->overdue == 'true') {
                $query->overdue();
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDirection = $request->get('sort_direction', 'desc');
            $query->orderBy($sortBy, $sortDirection);

            $tasks = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $tasks,
                'message' => 'Tasks retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve tasks: ' . $e->getMessage(), [
                'url' => $request->fullUrl(),
                'input' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'assignee' => 'required|string|max:255',
                'due_date' => 'nullable|date',
                'progress' => 'nullable|integer|min:0|max:100',
                'status' => 'nullable|in:todo,inProgress,done'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $task = Task::create($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $task,
                'message' => 'Task created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $task,
                'message' => 'Task retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'assignee' => 'sometimes|required|string|max:255',
                'due_date' => 'nullable|date',
                'progress' => 'nullable|integer|min:0|max:100',
                'status' => 'nullable|in:todo,inProgress,done'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $task->update($validator->validated());

            return response()->json([
                'success' => true,
                'data' => $task,
                'message' => 'Task updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        try {
            $task->delete();

            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get task statistics
     */
    public function stats(): JsonResponse
    {
        try {
            $total = Task::count();
            $todo = Task::where('status', 'todo')->count();
            $inProgress = Task::where('status', 'inProgress')->count();
            $done = Task::where('status', 'done')->count();
            $overdue = Task::where('due_date', '<', now())->where('status', '!=', 'done')->count();
            $completionRate = $total > 0 ? round(($done / $total) * 100, 2) : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'todo' => $todo,
                    'inProgress' => $inProgress,
                    'done' => $done,
                    'overdue' => $overdue,
                    'completion_rate' => $completionRate
                ],
                'message' => 'Task statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve task statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
