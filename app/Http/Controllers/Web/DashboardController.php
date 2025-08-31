<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            // Admin dashboard - show all tasks
            $stats = [
                'total_tasks' => Task::count(),
                'pending_tasks' => Task::where('status', 'pending')->count(),
                'in_progress_tasks' => Task::where('status', 'in-progress')->count(),
                'completed_tasks' => Task::where('status', 'completed')->count(),
                'overdue_tasks' => Task::where('due_date', '<', now()->toDateString())->where('status', '!=', 'completed')->count(),
                'total_users' => User::count(),
            ];
            
            $recent_tasks = Task::with(['assignedUser', 'creator'])
                ->latest()
                ->take(5)
                ->get();
                
        } else {
            // Regular user dashboard - show only assigned tasks
            $stats = [
                'assigned_tasks' => Task::where('assigned_to', $user->id)->count(),
                'pending_tasks' => Task::where('assigned_to', $user->id)->where('status', 'pending')->count(),
                'in_progress_tasks' => Task::where('assigned_to', $user->id)->where('status', 'in-progress')->count(),
                'completed_tasks' => Task::where('assigned_to', $user->id)->where('status', 'completed')->count(),
                'overdue_tasks' => Task::where('assigned_to', $user->id)
                    ->where('due_date', '<', now()->toDateString())
                    ->where('status', '!=', 'completed')
                    ->count(),
            ];
            
            $recent_tasks = Task::with(['assignedUser', 'creator'])
                ->where('assigned_to', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }
        
        return view('dashboard', compact('stats', 'recent_tasks', 'user'));
    }
}
