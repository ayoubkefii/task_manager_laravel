@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Overview Stats -->
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="stats-card">
                <div class="stats-number text-primary">{{ $taskStats['total'] }}</div>
                <div class="stats-label">Total Tasks</div>
                <i class="bi bi-list-task display-6 text-primary opacity-25 mt-3"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="stats-card">
                <div class="stats-number text-warning">{{ $taskStats['pending'] }}</div>
                <div class="stats-label">Pending Tasks</div>
                <i class="bi bi-clock display-6 text-warning opacity-25 mt-3"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="300">
            <div class="stats-card">
                <div class="stats-number text-info">{{ $taskStats['in_progress'] }}</div>
                <div class="stats-label">In Progress</div>
                <i class="bi bi-arrow-repeat display-6 text-info opacity-25 mt-3"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="400">
            <div class="stats-card">
                <div class="stats-number text-success">{{ $taskStats['completed'] }}</div>
                <div class="stats-label">Completed</div>
                <i class="bi bi-check-circle display-6 text-success opacity-25 mt-3"></i>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4" data-aos="fade-up" data-aos-delay="500">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart me-2"></i>Tasks by Status
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="tasksByStatusChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>Tasks by Month
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="tasksByMonthChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="row mb-4" data-aos="fade-up" data-aos-delay="600">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-people me-2"></i>User Overview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="display-4 text-primary mb-2">{{ $userStats['total'] }}</div>
                        <p class="text-muted mb-3">Total Users</p>
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="h4 text-warning">{{ $userStats['admins'] }}</div>
                                <small class="text-muted">Admins</small>
                            </div>
                            <div class="col-6">
                                <div class="h4 text-info">{{ $userStats['regular_users'] }}</div>
                                <small class="text-muted">Regular Users</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-trophy me-2"></i>Top Performing Users
                    </h5>
                </div>
                <div class="card-body">
                    @if($topUsers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Tasks Assigned</th>
                                        <th>Tasks Completed</th>
                                        <th>Completion Rate</th>
                                        <th>Performance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topUsers as $user)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-3" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                                        <span>{{ substr($user->name, 0, 1) }}</span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold">{{ $user->name }}</h6>
                                                        <small class="text-muted">{{ $user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $user->assigned_tasks_count }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $user->completed_tasks_count }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $rate = $user->assigned_tasks_count > 0 
                                                        ? round(($user->completed_tasks_count / $user->assigned_tasks_count) * 100, 1)
                                                        : 0;
                                                @endphp
                                                <span class="fw-medium">{{ $rate }}%</span>
                                            </td>
                                            <td>
                                                @if($rate >= 80)
                                                    <span class="badge bg-success">Excellent</span>
                                                @elseif($rate >= 60)
                                                    <span class="badge bg-warning">Good</span>
                                                @else
                                                    <span class="badge bg-danger">Needs Improvement</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted"></i>
                            <p class="text-muted mt-2">No user data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Analytics -->
    <div class="row" data-aos="fade-up" data-aos-delay="700">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Task Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="h3 text-danger">{{ $taskStats['overdue'] }}</div>
                            <small class="text-muted">Overdue Tasks</small>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="h3 text-warning">{{ \App\Models\Task::where('due_date', '=', now()->addDays(1)->toDateString())->count() }}</div>
                            <small class="text-muted">Due Tomorrow</small>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="h3 text-info">{{ \App\Models\Task::where('due_date', '<=', now()->addDays(7)->toDateString())->where('due_date', '>', now()->toDateString())->where('status', '!=', 'completed')->count() }}</div>
                            <small class="text-muted">Due This Week</small>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="h3 text-success">{{ \App\Models\Task::where('status', 'completed')->whereDate('updated_at', today())->count() }}</div>
                            <small class="text-muted">Completed Today</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tasks by Status Chart
    const statusCtx = document.getElementById('tasksByStatusChart').getContext('2d');
    const statusData = @json($tasksByStatus);
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
            datasets: [{
                data: statusData.map(item => item.count),
                backgroundColor: [
                    '#ffc107', // Pending - Warning
                    '#17a2b8', // In Progress - Info
                    '#28a745'  // Completed - Success
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Tasks by Month Chart
    const monthCtx = document.getElementById('tasksByMonthChart').getContext('2d');
    const monthData = @json($tasksByMonth);
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    
    new Chart(monthCtx, {
        type: 'line',
        data: {
            labels: monthData.map(item => monthNames[item.month - 1]),
            datasets: [{
                label: 'Tasks Created',
                data: monthData.map(item => item.count),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endpush
