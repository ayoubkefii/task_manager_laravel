@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card" data-aos="fade-right">
                <div class="card-body text-center">
                    <div class="avatar-circle mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                        <span>{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <h3 class="fw-bold mb-2">{{ $user->name }}</h3>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                    
                    @if($user->role === 'admin')
                        <span class="badge bg-warning text-dark fs-6">Administrator</span>
                    @else
                        <span class="badge bg-info fs-6">Regular User</span>
                    @endif
                    
                    <div class="mt-4">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="h4 text-primary">{{ $user->assigned_tasks_count }}</div>
                                <small class="text-muted">Tasks Assigned</small>
                            </div>
                            <div class="col-6">
                                <div class="h4 text-success">{{ $user->created_tasks_count }}</div>
                                <small class="text-muted">Tasks Created</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        @php
                            $completionRate = $user->assigned_tasks_count > 0 
                                ? round(($user->completedTasks->count() / $user->assigned_tasks_count) * 100, 1)
                                : 0;
                        @endphp
                        <h6 class="text-muted mb-2">Task Completion Rate</h6>
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: {{ $completionRate }}%"></div>
                        </div>
                        <span class="fw-bold">{{ $completionRate }}%</span>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3" data-aos="fade-right" data-aos-delay="100">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bi bi-gear me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-2"></i>Edit User
                        </a>
                        @if($user->id !== auth()->id())
                            <button class="btn btn-danger btn-sm" onclick="deleteUser({{ $user->id }})">
                                <i class="bi bi-trash me-2"></i>Delete User
                            </button>
                        @endif
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card" data-aos="fade-left">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-list-task me-2"></i>Recent Tasks
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentTasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTasks as $task)
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-1 fw-bold">{{ $task->title }}</h6>
                                                    <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                </div>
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
                                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('tasks.index', ['assigned_to' => $user->id]) }}" class="btn btn-outline-primary">
                                <i class="bi bi-list-ul me-2"></i>View All Tasks
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <h5 class="text-muted mt-3">No tasks assigned</h5>
                            <p class="text-muted">This user hasn't been assigned any tasks yet.</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card mt-4" data-aos="fade-left" data-aos-delay="100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Task Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="h3 text-warning">{{ $user->assignedTasks->where('status', 'pending')->count() }}</div>
                            <small class="text-muted">Pending</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="h3 text-info">{{ $user->assignedTasks->where('status', 'in-progress')->count() }}</div>
                            <small class="text-muted">In Progress</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="h3 text-success">{{ $user->assignedTasks->where('status', 'completed')->count() }}</div>
                            <small class="text-muted">Completed</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="h3 text-danger">{{ $user->assignedTasks->where('due_date', '<', now())->where('status', '!=', 'completed')->count() }}</div>
                            <small class="text-muted">Overdue</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/users/${userId}`;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
