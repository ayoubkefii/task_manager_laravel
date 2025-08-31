<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Task statistics
        $taskStats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in-progress')->count(),
            'completed' => Task::where('status', 'completed')->count(),
            'overdue' => Task::where('due_date', '<', now()->toDateString())->where('status', '!=', 'completed')->count(),
        ];
        
        // User statistics
        $userStats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'regular_users' => User::where('role', 'user')->count(),
        ];
        
        // Tasks by status chart data
        $tasksByStatus = Task::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
            
        // Tasks by month chart data
        $tasksByMonth = Task::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as count'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
            
        // Top performing users
        $topUsers = User::withCount(['assignedTasks', 'completedTasks'])
            ->where('role', 'user')
            ->orderBy('completed_tasks_count', 'desc')
            ->take(5)
            ->get();
            
        return view('analytics.index', compact('taskStats', 'userStats', 'tasksByStatus', 'tasksByMonth', 'topUsers'));
    }
}
