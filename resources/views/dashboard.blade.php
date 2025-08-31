@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white border-0">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-6 fw-bold mb-2">
                                Welcome back, {{ $user->name }}! 👋
                            </h1>
                            <p class="mb-0 fs-5 opacity-75">
                                Here's what's happening with your tasks today
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="avatar-circle mx-auto mx-md-0" style="width: 80px; height: 80px; font-size: 2rem;">
                                <span>{{ substr($user->name, 0, 1) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4" data-aos="fade-up">
        @if($user->isAdmin())
            <!-- Admin Stats -->
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-number text-primary">{{ $stats['total_tasks'] }}</div>
                    <div class="stats-label">Total Tasks</div>
                    <i class="bi bi-list-task display-6 text-primary opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-number text-warning">{{ $stats['pending_tasks'] }}</div>
                    <div class="stats-label">Pending Tasks</div>
                    <i class="bi bi-clock display-6 text-warning opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-number text-info">{{ $stats['in_progress_tasks'] }}</div>
                    <div class="stats-label">In Progress</div>
                    <i class="bi bi-arrow-repeat display-6 text-info opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-number text-success">{{ $stats['completed_tasks'] }}</div>
                    <div class="stats-label">Completed</div>
                    <i class="bi bi-check-circle display-6 text-success opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="500">
                <div class="stats-card">
                    <div class="stats-number text-danger">{{ $stats['overdue_tasks'] }}</div>
                    <div class="stats-label">Overdue</div>
                    <i class="bi bi-exclamation-triangle display-6 text-danger opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="600">
                <div class="stats-card">
                    <div class="stats-number text-secondary">{{ $stats['total_users'] }}</div>
                    <div class="stats-label">Total Users</div>
                    <i class="bi bi-people display-6 text-secondary opacity-25 mt-3"></i>
                </div>
            </div>
        @else
            <!-- Regular User Stats -->
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="stats-card">
                    <div class="stats-number text-primary">{{ $stats['assigned_tasks'] }}</div>
                    <div class="stats-label">My Tasks</div>
                    <i class="bi bi-list-task display-6 text-primary opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="stats-card">
                    <div class="stats-number text-warning">{{ $stats['pending_tasks'] }}</div>
                    <div class="stats-label">Pending</div>
                    <i class="bi bi-clock display-6 text-warning opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="stats-card">
                    <div class="stats-number text-info">{{ $stats['in_progress_tasks'] }}</div>
                    <div class="stats-label">In Progress</div>
                    <i class="bi bi-arrow-repeat display-6 text-info opacity-25 mt-3"></i>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="400">
                <div class="stats-card">
                    <div class="stats-number text-success">{{ $stats['completed_tasks'] }}</div>
                    <div class="stats-label">Completed</div>
                    <i class="bi bi-check-circle display-6 text-success opacity-25 mt-3"></i>
                </div>
            </div>
        @endif
    </div>

    <!-- Recent Tasks Section -->
    <div class="row" data-aos="fade-up" data-aos-delay="700">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i>
                            Recent Tasks
                        </h4>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-arrow-right me-1"></i>View All
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recent_tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Assigned To</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_tasks as $task)
                                        <tr class="task-card {{ $task->status }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-3" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                                        <span>{{ substr($task->assignedUser->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold">{{ $task->title }}</h6>
                                                        <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $task->assignedUser->name }}</span>
                                                @if($task->assignedUser->isAdmin())
                                                    <span class="badge bg-warning text-dark ms-2">Admin</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($task->status === 'pending')
                                                    <span class="badge badge-pending">Pending</span>
                                                @elseif($task->status === 'in-progress')
                                                    <span class="badge badge-in-progress">In Progress</span>
                                                @else
                                                    <span class="badge badge-completed">Completed</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-medium {{ $task->isOverdue() ? 'text-danger' : '' }}">
                                                    {{ $task->getFormattedDueDateAttribute() }}
                                                </span>
                                                @if($task->isOverdue())
                                                    <i class="bi bi-exclamation-triangle text-danger ms-1"></i>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-warning btn-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h5 class="text-muted mt-3">No tasks found</h5>
                            <p class="text-muted">Get started by creating your first task!</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Create Task
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4" data-aos="fade-up" data-aos-delay="800">
        <div class="col-12">
            <div class="card bg-gradient-light border-0">
                <div class="card-body text-center">
                    <h5 class="mb-3">Quick Actions</h5>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create Task
                        </a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-list-task me-2"></i>View All Tasks
                        </a>
                        @if($user->isAdmin())
                            <a href="{{ route('users.index') }}" class="btn btn-outline-info">
                                <i class="bi bi-people me-2"></i>Manage Users
                            </a>
                            <a href="{{ route('analytics') }}" class="btn btn-outline-success">
                                <i class="bi bi-graph-up me-2"></i>Analytics
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Add some interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to task rows
    const taskRows = document.querySelectorAll('.task-card');
    taskRows.forEach(row => {
        row.addEventListener('click', function() {
            const viewBtn = this.querySelector('.btn-outline-primary');
            if (viewBtn) {
                viewBtn.click();
            }
        });
    });
    
    // Add hover effects to stats cards
    const statsCards = document.querySelectorAll('.stats-card');
    statsCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});
</script>
@endpush
