<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * Task Controller with comprehensive task management functionality
 * 
 * @method \App\Models\User Auth::user() Returns the authenticated user
 */

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Task::with(['assignedUser', 'creator']);

        // If user is not admin, only show their tasks
        if (!$user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('due_date')) {
            $query->where('due_date', $request->due_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => 'Tasks retrieved successfully'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:users,id',
            'due_date' => 'required|date|after:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'created_by' => Auth::id(),
            'due_date' => $request->due_date,
            'status' => 'pending'
        ]);

        $task->load(['assignedUser', 'creator']);

        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $task = Task::with(['assignedUser', 'creator'])->findOrFail($id);

        // Check if user can view this task
        if (!$user->isAdmin() && $task->assigned_to !== $user->id && $task->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this task'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task retrieved successfully'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $task = Task::findOrFail($id);

        // Check if user can update this task
        if (!$user->isAdmin() && $task->assigned_to !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this task'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'assigned_to' => 'sometimes|required|exists:users,id',
            'due_date' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:pending,in-progress,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Regular users can only update status
        if (!$user->isAdmin()) {
            $request->merge([
                'title' => $task->title,
                'description' => $task->description,
                'assigned_to' => $task->assigned_to,
                'due_date' => $task->due_date,
            ]);
        }

        $task->update($request->all());
        $task->load(['assignedUser', 'creator']);

        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $task = Task::findOrFail($id);

        // Only admins can delete tasks
        if (!$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete tasks'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    /**
     * Reassign task to another user (admin only)
     */
    public function reassign(Request $request, string $id): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to reassign tasks'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'assigned_to' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $task = Task::findOrFail($id);
        $task->update(['assigned_to' => $request->assigned_to]);
        $task->load(['assignedUser', 'creator']);

        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task reassigned successfully'
        ]);
    }

    /**
     * Get all users for task assignment
     */
    public function getUsers(): JsonResponse
    {
        $users = User::select('id', 'name', 'email', 'role')->get();

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => 'Users retrieved successfully'
        ]);
    }

    /**
     * Get task statistics for the authenticated user
     */
    public function getStats(): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            // Admin sees all task statistics
            $stats = [
                'total_tasks' => Task::count(),
                'pending_tasks' => Task::where('status', 'pending')->count(),
                'in_progress_tasks' => Task::where('status', 'in-progress')->count(),
                'completed_tasks' => Task::where('status', 'completed')->count(),
                'overdue_tasks' => Task::where('due_date', '<', now()->toDateString())->count(),
                'tasks_due_today' => Task::where('due_date', now()->toDateString())->count(),
                'tasks_due_this_week' => Task::whereBetween('due_date', [now()->toDateString(), now()->addWeek()->toDateString()])->count(),
            ];
        } else {
            // Regular users see only their assigned tasks statistics
            $stats = [
                'total_assigned_tasks' => Task::where('assigned_to', $user->id)->count(),
                'pending_tasks' => Task::where('assigned_to', $user->id)->where('status', 'pending')->count(),
                'in_progress_tasks' => Task::where('assigned_to', $user->id)->where('status', 'in-progress')->count(),
                'completed_tasks' => Task::where('assigned_to', $user->id)->where('status', 'completed')->count(),
                'overdue_tasks' => Task::where('assigned_to', $user->id)->where('due_date', '<', now()->toDateString())->count(),
                'tasks_due_today' => Task::where('assigned_to', $user->id)->where('due_date', now()->toDateString())->count(),
                'tasks_due_this_week' => Task::where('assigned_to', $user->id)->whereBetween('due_date', [now()->toDateString(), now()->addWeek()->toDateString()])->count(),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Task statistics retrieved successfully'
        ]);
    }

    /**
     * Bulk update task statuses
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
            'status' => 'required|in:pending,in-progress,completed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $taskIds = $request->task_ids;
        $status = $request->status;
        $updatedCount = 0;

        foreach ($taskIds as $taskId) {
            $task = Task::find($taskId);
            
            if ($task) {
                // Check if user can update this task
                if ($user->isAdmin() || $task->assigned_to === $user->id) {
                    $task->update(['status' => $status]);
                    $updatedCount++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'updated_count' => $updatedCount,
                'total_requested' => count($taskIds)
            ],
            'message' => "Successfully updated $updatedCount tasks to $status status"
        ]);
    }

    /**
     * Get tasks by status with enhanced filtering
     */
    public function getTasksByStatus(Request $request, string $status): JsonResponse
    {
        $validator = Validator::make(['status' => $status], [
            'status' => 'required|in:pending,in-progress,completed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status',
                'errors' => $validator->errors()
            ], 422);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Task::where('status', $status)
            ->with(['assignedUser:id,name,email,role', 'creator:id,name,email,role']);

        // Non-admin users can only see their assigned tasks
        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }

        // Apply additional filters
        if ($request->has('due_date_from')) {
            $query->where('due_date', '>=', $request->due_date_from);
        }

        if ($request->has('due_date_to')) {
            $query->where('due_date', '<=', $request->due_date_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'due_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => "Tasks with $status status retrieved successfully"
        ]);
    }

    /**
     * Get overdue tasks
     */
    public function getOverdueTasks(): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Task::where('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->with(['assignedUser:id,name,email,role', 'creator:id,name,email,role']);

        // Non-admin users can only see their overdue tasks
        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }

        $tasks = $query->orderBy('due_date', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => 'Overdue tasks retrieved successfully'
        ]);
    }

    /**
     * Get tasks due today
     */
    public function getTasksDueToday(): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Task::where('due_date', now()->toDateString())
            ->with(['assignedUser:id,name,email,role', 'creator:id,name,email,role']);

        // Non-admin users can only see their tasks due today
        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }

        $tasks = $query->orderBy('due_date', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => 'Tasks due today retrieved successfully'
        ]);
    }
}
