@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-gradient-primary">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0" data-aos="zoom-in">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="display-1 text-muted mb-3">404</div>
                            <h2 class="fw-bold text-dark mb-3">Page Not Found</h2>
                            <p class="text-muted mb-4">The page you're looking for doesn't exist or has been moved.</p>
                            
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="bi bi-house-door me-2"></i>Go to Dashboard
                                </a>
                                <a href="{{ route('tasks.index') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-list-task me-2"></i>View Tasks
                                </a>
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Go Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
