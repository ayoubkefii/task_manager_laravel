@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-list-task me-2"></i>All Tasks
                        </h4>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create Task
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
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
                                    @foreach($tasks as $task)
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
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $tasks->links() }}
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
</div>
@endsection
