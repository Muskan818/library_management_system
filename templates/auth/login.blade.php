@extends('layouts.main')

@section('title', 'Login - Library Management System')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Login</h2>
        <p class="auth-subtitle">Enter your credentials to access the system</p>
        
        <form id="loginForm" class="auth-form">
            <input type="hidden" name="csrf_token" id="csrf_token" value="{{ $csrf_token ?? '' }}">
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="Enter your email"
                    required
                    autocomplete="email"
                >
                <span class="error-message" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
                <span class="error-message" id="passwordError"></span>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
                    <span class="btn-text">Login</span>
                    <span class="btn-loader" style="display: none;">Loading...</span>
                </button>
            </div>

            <div class="alert alert-error" id="loginError" style="display: none;"></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="/library_management_system/assets/js/auth.js"></script>
@endpush
