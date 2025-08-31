@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-eye me-2"></i>Task Details
                        </h4>
                        <div class="btn-group" role="group">
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-left me-1"></i>Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 class="text-primary mb-3">{{ $task->title }}</h3>
                            <p class="text-muted mb-4">{{ $task->description }}</p>
                            
                            <div class="row mb-4">
                                <div class="col-sm-6">
                                    <h6 class="text-muted text-uppercase small mb-2">Status</h6>
                                    @if($task->status === 'pending')
                                        <span class="badge badge-pending fs-6">Pending</span>
                                    @elseif($task->status === 'in-progress')
                                        <span class="badge badge-in-progress fs-6">In Progress</span>
                                    @else
                                        <span class="badge badge-completed fs-6">Completed</span>
                                    @endif
                                </div>
                                <div class="col-sm-6">
                                    <h6 class="text-muted text-uppercase small mb-2">Priority</h6>
                                    <span class="badge bg-info fs-6">Normal</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="text-muted text-uppercase small mb-3">Task Information</h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Assigned To</small>
                                        <div class="d-flex align-items-center mt-1">
                                            <div class="avatar-circle me-2" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                                <span>{{ substr($task->assignedUser->name, 0, 1) }}</span>
                                            </div>
                                            <span class="fw-medium">{{ $task->assignedUser->name }}</span>
                                            @if($task->assignedUser->isAdmin())
                                                <span class="badge bg-warning text-dark ms-2">Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Created By</small>
                                        <span class="fw-medium">{{ $task->creator->name }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Due Date</small>
                                        <span class="fw-medium {{ $task->isOverdue() ? 'text-danger' : '' }}">
                                            {{ $task->getFormattedDueDateAttribute() }}
                                        </span>
                                        @if($task->isOverdue())
                                            <i class="bi bi-exclamation-triangle text-danger ms-1"></i>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Created</small>
                                        <span class="fw-medium">{{ $task->created_at->format('M d, Y') }}</span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">Last Updated</small>
                                        <span class="fw-medium">{{ $task->updated_at->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($user->isAdmin() || $task->assigned_to === $user->id)
                        <div class="mt-4 pt-4 border-top">
                            <h6 class="text-muted text-uppercase small mb-3">Quick Actions</h6>
                            <div class="d-flex gap-2">
                                @if($task->status !== 'completed')
                                    <button class="btn btn-success btn-sm" onclick="updateTaskStatus('{{ $task->id }}', 'completed')">
                                        <i class="bi bi-check-circle me-1"></i>Mark Complete
                                    </button>
                                @endif
                                
                                @if($task->status === 'pending')
                                    <button class="btn btn-info btn-sm" onclick="updateTaskStatus('{{ $task->id }}', 'in-progress')">
                                        <i class="bi bi-arrow-repeat me-1"></i>Start Progress
                                    </button>
                                @endif
                                
                                @if($user->isAdmin())
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#reassignModal">
                                        <i class="bi bi-people me-1"></i>Reassign
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($user->isAdmin())
<!-- Reassign Modal -->
<div class="modal fade" id="reassignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reassign Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reassignForm">
                    <div class="mb-3">
                        <label for="new_user" class="form-label">Assign To</label>
                        <select class="form-select" id="new_user" name="new_user" required>
                            <option value="">Select User</option>
                            @foreach(\App\Models\User::where('id', '!=', $task->assigned_to)->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="reassignTask()">Reassign</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function updateTaskStatus(taskId, status) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/api/tasks/${taskId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to update task status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the task');
    });
}

function reassignTask() {
    const newUserId = document.getElementById('new_user').value;
    if (!newUserId) {
        alert('Please select a user');
        return;
    }
    
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/api/tasks/{{ $task->id }}/reassign`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ assigned_to: newUserId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to reassign task');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while reassigning the task');
    });
}
</script>
@endpush
