<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get tasks assigned to this user
     */
    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Get tasks created by this user
     */
    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    /**
     * Get user's task statistics
     */
    public function getTaskStats(): array
    {
        return [
            'total_assigned' => $this->assignedTasks()->count(),
            'pending' => $this->assignedTasks()->pending()->count(),
            'in_progress' => $this->assignedTasks()->inProgress()->count(),
            'completed' => $this->assignedTasks()->completed()->count(),
            'overdue' => $this->assignedTasks()->overdue()->count(),
            'due_today' => $this->assignedTasks()->dueToday()->count(),
            'due_this_week' => $this->assignedTasks()->dueThisWeek()->count(),
        ];
    }

    /**
     * Get user's overdue tasks
     */
    public function getOverdueTasks()
    {
        return $this->assignedTasks()->overdue()->orderBy('due_date', 'asc')->get();
    }

    /**
     * Get user's tasks due today
     */
    public function getTasksDueToday()
    {
        return $this->assignedTasks()->dueToday()->orderBy('due_date', 'asc')->get();
    }

    /**
     * Get user's tasks due this week
     */
    public function getTasksDueThisWeek()
    {
        return $this->assignedTasks()->dueThisWeek()->orderBy('due_date', 'asc')->get();
    }

    /**
     * Check if user has overdue tasks
     */
    public function hasOverdueTasks(): bool
    {
        return $this->assignedTasks()->overdue()->exists();
    }

    /**
     * Check if user has tasks due today
     */
    public function hasTasksDueToday(): bool
    {
        return $this->assignedTasks()->dueToday()->exists();
    }

    /**
     * Get user's task completion rate
     */
    public function getTaskCompletionRate(): float
    {
        $total = $this->assignedTasks()->count();
        if ($total === 0) {
            return 0.0;
        }
        
        $completed = $this->assignedTasks()->completed()->count();
        return round(($completed / $total) * 100, 2);
    }

    /**
     * Get user's average task completion time (in days)
     */
    public function getAverageTaskCompletionTime(): ?float
    {
        $completedTasks = $this->assignedTasks()->completed()->get();
        
        if ($completedTasks->isEmpty()) {
            return null;
        }
        
        $totalDays = 0;
        foreach ($completedTasks as $task) {
            $created = $task->created_at;
            $updated = $task->updated_at;
            $days = $created->diffInDays($updated);
            $totalDays += $days;
        }
        
        return round($totalDays / $completedTasks->count(), 2);
    }
    
    /**
     * Get user's completed tasks count
     */
    public function completedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to')->where('status', 'completed');
    }
}
