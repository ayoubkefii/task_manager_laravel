@extends('layouts.app')

@section('title', 'Users Management')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-people me-2"></i>Users Management
                        </h4>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-info btn-sm" onclick="exportUsers()">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                <i class="bi bi-person-plus me-1"></i>Add User
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Tasks Assigned</th>
                                        <th>Tasks Created</th>
                                        <th>Completion Rate</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-3" style="width: 40px; height: 40px; font-size: 1.1rem;">
                                                        <span>{{ substr($user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold">{{ $user->name }}</h6>
                                                        <small class="text-muted">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($user->role === 'admin')
                                                    <span class="badge bg-warning text-dark">Admin</span>
                                                @else
                                                    <span class="badge bg-info">User</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $user->assigned_tasks_count }}</span>
                                                @if($user->assignedTasks->count() > 0)
                                                    <small class="text-muted d-block">
                                                        Recent: {{ $user->assignedTasks->first()->title }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $user->created_tasks_count }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $completionRate = $user->assigned_tasks_count > 0 
                                                        ? round(($user->completedTasks->count() / $user->assigned_tasks_count) * 100, 1)
                                                        : 0;
                                                @endphp
                                                <div class="d-flex align-items-center">
                                                    <div class="progress me-2" style="width: 60px; height: 8px;">
                                                        <div class="progress-bar bg-success" style="width: {{ $completionRate }}%"></div>
                                                    </div>
                                                    <span class="fw-medium">{{ $completionRate }}%</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if($user->assignedTasks->where('status', 'overdue')->count() > 0)
                                                    <span class="badge bg-danger">Overdue Tasks</span>
                                                @elseif($user->assignedTasks->where('status', 'pending')->count() > 0)
                                                    <span class="badge bg-warning">Has Pending</span>
                                                @else
                                                    <span class="badge bg-success">All Good</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-primary btn-sm" onclick="viewUserDetails({{ $user->id }})">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-outline-warning btn-sm" onclick="editUser({{ $user->id }})">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    @if($user->role !== 'admin')
                                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteUser({{ $user->id }})">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-people display-1 text-muted"></i>
                            <h5 class="text-muted mt-3">No users found</h5>
                            <p class="text-muted">Get started by adding your first user!</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                <i class="bi bi-person-plus me-2"></i>Add User
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createUserForm" method="POST" action="{{ route('users.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback">Please provide a valid name.</div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback">Please provide a valid email address.</div>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="invalid-feedback">Please select a role.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="invalid-feedback">Please provide a password (minimum 8 characters).</div>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        <div class="invalid-feedback">Please confirm your password.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createUser()">Create User</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function viewUserDetails(userId) {
    // Redirect to user details page
    window.location.href = `/users/${userId}`;
}

function editUser(userId) {
    // Redirect to user edit page
    window.location.href = `/users/${userId}/edit`;
}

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

function createUser() {
    const form = document.getElementById('createUserForm');
    if (form.checkValidity()) {
        form.submit();
    } else {
        form.classList.add('was-validated');
    }
}

function exportUsers() {
    // Export users data to CSV or Excel
    alert('Export functionality will be implemented here');
}
</script>
@endpush
