@extends('layouts.app')

@section('title', 'Welcome to Task Manager Pro')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-gradient-primary">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold text-white mb-4">
                    Task Manager Pro
                </h1>
                <p class="lead text-white-50 mb-4">
                    Streamline your workflow, boost productivity, and never miss a deadline again. 
                    The ultimate task management solution for teams and individuals.
                </p>
                
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Get Started
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Sign Up Free
                    </a>
                </div>
                
                <div class="row text-white-50">
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>Task Management</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>Team Collaboration</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>Real-time Updates</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>Analytics Dashboard</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="avatar-circle mx-auto mb-3" style="width: 100px; height: 100px; font-size: 3rem;">
                                <i class="bi bi-kanban-fill text-primary"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Welcome Back!</h3>
                            <p class="text-muted">Sign in to your account to continue</p>
                        </div>
                        
                        <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                            @csrf
                            
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                <label for="email">
                                    <i class="bi bi-envelope me-2"></i>Email Address
                                </label>
                            </div>

                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                                </button>
                            </div>

                            <div class="text-center">
                                <p class="mb-0 text-muted">
                                    Don't have an account? 
                                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold">
                                        Sign up here
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-dark mb-3">Why Choose Task Manager Pro?</h2>
                <p class="lead text-muted">Built with modern technology and designed for productivity</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="avatar-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="bi bi-lightning text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Lightning Fast</h5>
                        <p class="text-muted">Built with Laravel 12 and modern web technologies for optimal performance.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="avatar-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="bi bi-shield-check text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Secure & Reliable</h5>
                        <p class="text-muted">Enterprise-grade security with role-based access control and data protection.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="avatar-circle mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; background: linear-gradient(135deg, #ffc107, #fd7e14);">
                            <i class="bi bi-phone text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Mobile First</h5>
                        <p class="text-muted">Responsive design that works perfectly on all devices and screen sizes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
