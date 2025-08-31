<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'assigned_to',
        'created_by',
        'status',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * Get the user assigned to this task
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who created this task
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for pending tasks
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for in-progress tasks
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in-progress');
    }

    /**
     * Scope for completed tasks
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
                    ->where('status', '!=', 'completed');
    }

    /**
     * Scope for tasks due today
     */
    public function scopeDueToday($query)
    {
        return $query->where('due_date', now()->toDateString());
    }

    /**
     * Scope for tasks due this week
     */
    public function scopeDueThisWeek($query)
    {
        return $query->whereBetween('due_date', [
            now()->toDateString(),
            now()->addWeek()->toDateString()
        ]);
    }

    /**
     * Check if task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now()->toDateString() && $this->status !== 'completed';
    }

    /**
     * Check if task is due today
     */
    public function isDueToday(): bool
    {
        return $this->due_date->toDateString() === now()->toDateString();
    }

    /**
     * Get task priority based on due date and status
     */
    public function getPriorityAttribute(): string
    {
        if ($this->isOverdue()) {
            return 'high';
        }
        
        if ($this->isDueToday()) {
            return 'medium';
        }
        
        if ($this->due_date->diffInDays(now()) <= 3) {
            return 'medium';
        }
        
        return 'low';
    }

    /**
     * Get formatted due date
     */
    public function getFormattedDueDateAttribute(): string
    {
        if ($this->isOverdue()) {
            return $this->due_date->format('M d, Y') . ' (Overdue)';
        }
        
        if ($this->isDueToday()) {
            return $this->due_date->format('M d, Y') . ' (Due Today)';
        }
        
        return $this->due_date->format('M d, Y');
    }
}
