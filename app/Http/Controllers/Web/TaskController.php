<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $query = Task::with(['assignedUser', 'creator']);
        
        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('due_date')) {
            $query->where('due_date', $request->due_date);
        }
        
        // Regular users can only see their assigned tasks
        if (!$user->isAdmin()) {
            $query->where('assigned_to', $user->id);
        }
        
        $tasks = $query->latest()->paginate(15);
        
        return view('tasks.index', compact('tasks', 'user'));
    }
    
    public function create()
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('tasks.create', compact('users'));
    }
    
    public function show(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Check if user can view this task
        if (!$user->isAdmin() && $task->assigned_to !== $user->id && $task->created_by !== $user->id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('tasks.show', compact('task', 'user'));
    }
    
    public function edit(Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Check if user can edit this task
        if (!$user->isAdmin() && $task->assigned_to !== $user->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $users = User::select('id', 'name', 'email')->get();
        return view('tasks.edit', compact('task', 'users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:users,id',
            'due_date' => 'required|date|after:today',
        ]);
        
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'created_by' => Auth::id(),
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);
        
        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }
    
    public function update(Request $request, Task $task)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Check if user can edit this task
        if (!$user->isAdmin() && $task->assigned_to !== $user->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:users,id',
            'status' => 'required|in:pending,in-progress,completed',
            'due_date' => 'required|date',
        ]);
        
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);
        
        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task updated successfully!');
    }
}
